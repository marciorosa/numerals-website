<?php
declare(strict_types=1);

namespace Build;

/**
 * Lê as configurações de um arquivo .env FORA da raiz web.
 *
 * Ordem de busca:
 *  1. variável de ambiente BUILD_ENV_FILE (caminho completo);
 *  2. build-private/.env subindo de 1 a 5 níveis a partir da pasta do sistema, fora da raiz web
 *     (no Hostinger, subdomínio: ~/domains/<subdominio>/build-private/.env);
 *  3. app/.env (último recurso; a pasta app/ é bloqueada pelo .htaccess).
 */
final class Env
{
    /** @var array<string,string> */
    private static array $vars = [];
    private static ?string $file = null;
    /** @var list<string> */
    private static array $searched = [];

    /** Caminhos procurados, com a pasta da conta abreviada como "~" (para a mensagem de erro). */
    public static function searchedForDisplay(): array
    {
        $out = [];
        foreach (self::$searched as $p) {
            $out[] = (string) preg_replace('#^/home\d*/[^/]+#', '~', $p);
        }
        return $out;
    }

    public static function load(): void
    {
        $candidates = [];
        $fromEnv = getenv('BUILD_ENV_FILE');
        if (is_string($fromEnv) && $fromEnv !== '') {
            $candidates[] = $fromEnv;
        }
        // Procura build-private/.env subindo a partir da pasta do sistema (2 a 5 níveis), pulando
        // qualquer pasta que esteja dentro da raiz web. Cobre public_html/build e também
        // subdomínios com pasta própria (domains/<subdominio>/public_html).
        $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')) ?: '';
        for ($n = 1; $n <= 5; $n++) {
            $dir = dirname(APP_ROOT, $n);
            $real = realpath($dir) ?: $dir;
            if ($docRoot !== '' && strpos($real . '/', rtrim($docRoot, '/') . '/') === 0) {
                continue;
            }
            $candidates[] = $dir . '/build-private/.env';
            if ($dir === '/' || $dir === '.') {
                break;
            }
        }
        $home = getenv('HOME');
        if (is_string($home) && $home !== '') {
            $candidates[] = rtrim($home, '/') . '/build-private/.env';
        }
        if (preg_match('#^(/home\d*/[^/]+)/#', APP_ROOT, $m)) {
            $candidates[] = $m[1] . '/build-private/.env'; // pasta da conta no Hostinger
        }
        $candidates[] = APP_DIR . '/.env';
        self::$searched = $candidates = array_values(array_unique($candidates));

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                self::$file = $path;
                self::parse((string) file_get_contents($path));
                return;
            }
        }
    }

    private static function parse(string $content): void
    {
        foreach (preg_split('/\R/', $content) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
                $quote = $value[0];
                $value = substr($value, 1, -1);
                if ($quote === '"') {
                    $value = str_replace(['\\n', '\\"'], ["\n", '"'], $value);
                }
            }
            if (preg_match('/^[A-Z][A-Z0-9_]*$/', $key)) {
                self::$vars[$key] = $value;
            }
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        if (array_key_exists($key, self::$vars)) {
            return self::$vars[$key];
        }
        $v = getenv($key);
        return is_string($v) ? $v : $default;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $v = strtolower(self::get($key, $default ? 'true' : 'false'));
        return in_array($v, ['1', 'true', 'yes', 'on', 'sim'], true);
    }

    public static function int(string $key, int $default = 0): int
    {
        $v = self::get($key, (string) $default);
        return preg_match('/^-?\d+$/', $v) ? (int) $v : $default;
    }

    public static function file(): ?string
    {
        return self::$file;
    }
}
