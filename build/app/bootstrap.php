<?php
declare(strict_types=1);

/*
 * Inicialização comum a todas as páginas do Build v2.
 * Compatível com PHP 8.0+ (alvo: 8.3).
 */

define('APP_ROOT', dirname(__DIR__));
define('APP_DIR', __DIR__);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Build\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = APP_DIR . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_DIR . '/helpers.php';

Build\Env::load();

date_default_timezone_set(Build\Env::get('APP_TIMEZONE', 'America/Sao_Paulo'));
mb_internal_encoding('UTF-8');

$debug = Build\Env::bool('APP_DEBUG', false);
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

set_exception_handler(static function (Throwable $e) use ($debug): void {
    error_log('[build-v2] ' . get_class($e) . ': ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }
    $envHint = ' Confira o arquivo <code>build-private/.env</code> (pasta ao lado de <code>public_html</code>, dois níveis acima do sistema) — modelo em <code>.env.example</code>.';
    if ($e instanceof Build\ConfigException) {
        if (Build\Env::file() !== null) {
            $msg = 'Encontrei o arquivo de configuração, mas falta <code>DB_NAME</code> nele (confira se cada linha está no formato <code>CHAVE=valor</code>, sem espaços antes da chave).';
        } else {
            $msg = 'O sistema ainda não está configurado: não encontrei o arquivo <code>.env</code>. Procurei em:<ul style="font-size:13px;color:#374151">';
            foreach (Build\Env::searchedForDisplay() as $p) {
                $msg .= '<li><code>' . e($p) . '</code></li>';
            }
            $msg .= '</ul>Crie o arquivo em um desses lugares (o nome é exatamente <code>.env</code>, com o ponto e sem <code>.txt</code>), usando o modelo <code>.env.example</code>.';
        }
    } elseif ($e instanceof PDOException && in_array((int) ($e->errorInfo[1] ?? $e->getCode()), [1044, 1045, 1049, 2002, 2005, 2006], true)) {
        $code = (int) ($e->errorInfo[1] ?? $e->getCode());
        $why = [1044 => 'usuário sem acesso ao banco', 1045 => 'usuário ou senha do banco recusados', 1049 => 'banco não existe',
            2002 => 'servidor MySQL fora do ar ou endereço errado', 2005 => 'endereço do servidor MySQL inválido', 2006 => 'servidor MySQL caiu'][$code];
        $msg = 'Não foi possível conectar ao banco de dados (' . $why . ').' . $envHint;
    } else {
        $msg = $debug ? e($e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')') : 'Ocorreu um erro inesperado. Tente novamente.';
    }
    echo '<!doctype html><meta charset="utf-8"><title>Erro</title>'
        . '<div style="font-family:system-ui;max-width:560px;margin:15vh auto;padding:24px;border:1px solid #e5e7eb;border-radius:12px">'
        . '<h1 style="font-size:20px;margin:0 0 8px">Algo deu errado</h1><p style="color:#4b5563">' . $msg . '</p>'
        . (empty($_SESSION['user'])
            ? '<p><a href="' . e(url('login.php')) . '">Voltar ao login</a></p></div>'
            : '<p><a href="' . e(url('brazil/adm_menu.php')) . '">Voltar ao painel</a></p></div>');
});

Build\Security::sendHeaders();
Build\Session::start();
