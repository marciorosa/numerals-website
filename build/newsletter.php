<?php
declare(strict_types=1);

/*
 * Newsletter (página pública): pixel de leitura (?emaill=) e pedido de remoção (?email=).
 * O envio do painel acrescenta &n=<código do comunicado> aos dois links.
 * Leitura e remoção ficam registradas por comunicado em news_eventos; quem pede para sair
 * vai para o público "Remover" (DASH_ALVO_REMOVIDO, padrão 10) e não recebe mais nada.
 */

require __DIR__ . '/app/bootstrap.php';

use Build\Db;
use Build\Env;

$alvoRemovido = Env::int('DASH_ALVO_REMOVIDO', 10);
$n = max(0, req_int('n', 0));

/** @return array{0:int,1:int}|null [con_codigo, new_codigo] */
function news_contato(string $email): ?array
{
    if ($email === '' || strlen($email) > 255) {
        return null;
    }
    $r = Db::one('SELECT con_codigo, new_codigo FROM news_contatos WHERE con_Nome = ? LIMIT 1', [$email]);
    return $r === null ? null : [(int) $r['con_codigo'], (int) $r['new_codigo']];
}

function news_evento(int $news, int $con, string $tipo): void
{
    Db::run('INSERT IGNORE INTO news_eventos (new_codigo, con_codigo, nev_tipo, nev_data) VALUES (?, ?, ?, NOW())', [$news, $con, $tipo]);
}

// --- Pixel de leitura ---
$emaill = trim(req_get('emaill'));
if ($emaill !== '') {
    try {
        $c = news_contato($emaill);
        $news = $c === null ? 0 : ($n > 0 ? $n : $c[1]);
        if ($c !== null && $news > 0) {
            news_evento($news, $c[0], 'lido');
        }
    } catch (Throwable $ex) {
        error_log('[build-v2] newsletter pixel: ' . $ex->getMessage());
    }
    header('Content-Type: image/gif');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo base64_decode('R0lGODlhAQABAJAAAP8AAAAAACH5BAUQAAAALAAAAAABAAEAAAICBAEAOw==');
    exit;
}

// --- Remoção (opt-out) ---
$email = trim(req_get('email'));
$ok = false;
if ($email !== '') {
    try {
        $c = news_contato($email);
        if ($c !== null) {
            Db::run('UPDATE news_contatos SET alv_codigo = ? WHERE con_codigo = ?', [$alvoRemovido, $c[0]]);
            $news = $n > 0 ? $n : $c[1];
            if ($news > 0) {
                news_evento($news, $c[0], 'removido');
            }
        }
        $ok = true; // e-mail fora da lista: para quem pediu, o resultado é o mesmo
    } catch (Throwable $ex) {
        error_log('[build-v2] newsletter remoção: ' . $ex->getMessage());
    }
}

header('Content-Type: text/html; charset=UTF-8');
?><!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Newsletter · <?= e(Env::get('APP_NAME', 'Build')) ?></title>
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>"></head>
<body class="login-page"><main class="login-card">
<?php if ($email === ''): ?>
  <h1>Erro</h1><p>E-mail não identificado.</p>
<?php elseif ($ok): ?>
  <h1>Pronto</h1><p>O e-mail <strong><?= e($email) ?></strong> foi removido da nossa lista e não vai mais receber nossos comunicados.</p>
<?php else: ?>
  <h1>Erro</h1><p>Não foi possível remover o e-mail agora. Tente de novo em alguns minutos.</p>
<?php endif; ?>
</main></body></html>
