<?php
declare(strict_types=1);

namespace Build;

/**
 * Cliente SMTP mínimo (substitui o PHPMailer 5.2 antigo, que não roda bem no PHP 8).
 * Suporta SSL direto (porta 465, como o envio antigo), STARTTLS (587) ou sem criptografia.
 */
final class Mailer
{
    /** @var resource|null */
    private $sock = null;
    private string $host;
    private int $port;
    private string $secure;
    private string $user;
    private string $pass;
    private int $timeout;
    public string $lastError = '';

    public function __construct(string $host, int $port, string $secure, string $user, string $pass, int $timeout = 20)
    {
        $this->host = $host;
        $this->port = $port;
        $this->secure = strtolower($secure);
        $this->user = $user;
        $this->pass = $pass;
        $this->timeout = $timeout;
    }

    public function connect(): bool
    {
        if ($this->sock) {
            return true;
        }
        $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true, 'peer_name' => $this->host]]);
        $remote = ($this->secure === 'ssl' ? 'ssl://' : 'tcp://') . $this->host . ':' . $this->port;
        $sock = @stream_socket_client($remote, $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $ctx);
        if (!$sock) {
            $this->lastError = 'Conexão SMTP falhou: ' . $errstr;
            return false;
        }
        stream_set_timeout($sock, $this->timeout);
        $this->sock = $sock;
        try {
            $this->expect(220);
            $this->ehlo();
            if ($this->secure === 'tls') {
                $this->cmd('STARTTLS', 220);
                if (!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                    throw new \RuntimeException('Falha ao iniciar TLS.');
                }
                $this->ehlo();
            }
            if ($this->user !== '') {
                $this->cmd('AUTH LOGIN', 334);
                $this->cmd(base64_encode($this->user), 334);
                $this->cmd(base64_encode($this->pass), 235);
            }
        } catch (\RuntimeException $e) {
            $this->lastError = $e->getMessage();
            $this->close();
            return false;
        }
        return true;
    }

    public function send(string $fromEmail, string $fromName, string $to, string $subject, string $html): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = 'Endereço de e-mail inválido.';
            return false;
        }
        if (!$this->connect()) {
            return false;
        }
        try {
            $this->cmd('MAIL FROM:<' . $fromEmail . '>', 250);
            $this->cmd('RCPT TO:<' . $to . '>', [250, 251]);
            $this->cmd('DATA', 354);
            $domain = substr((string) strrchr($fromEmail, '@'), 1) ?: 'localhost';
            $headers = [
                'Date: ' . date('r'),
                'From: ' . self::encodeHeader($fromName) . ' <' . $fromEmail . '>',
                'To: <' . $to . '>',
                'Subject: ' . self::encodeHeader($subject),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $data = implode("\r\n", $headers) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($html), 76, "\r\n")) . "\r\n.";
            $this->cmd($data, 250);
            return true;
        } catch (\RuntimeException $e) {
            $this->lastError = $e->getMessage();
            try {
                $this->cmd('RSET', 250);
            } catch (\RuntimeException $ignored) {
                $this->close();
            }
            return false;
        }
    }

    public function close(): void
    {
        if ($this->sock) {
            @fwrite($this->sock, "QUIT\r\n");
            @fclose($this->sock);
        }
        $this->sock = null;
    }

    private static function encodeHeader(string $s): string
    {
        $s = str_replace(["\r", "\n"], ' ', $s);
        return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s;
    }

    private function ehlo(): void
    {
        $this->cmd('EHLO ' . (gethostname() ?: 'localhost'), 250);
    }

    /** @param int|list<int> $expect */
    private function cmd(string $line, $expect): string
    {
        if (@fwrite($this->sock, $line . "\r\n") === false) {
            throw new \RuntimeException('Falha ao escrever no servidor SMTP.');
        }
        return $this->expect($expect);
    }

    /** @param int|list<int> $expect */
    private function expect($expect): string
    {
        $resp = '';
        while (($line = fgets($this->sock, 1024)) !== false) {
            $resp .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr($resp, 0, 3);
        if (!in_array($code, (array) $expect, true)) {
            throw new \RuntimeException('SMTP: ' . trim($resp !== '' ? $resp : 'sem resposta'));
        }
        return $resp;
    }

    public function __destruct()
    {
        $this->close();
    }
}
