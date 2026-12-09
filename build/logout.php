<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

use Build\Auth;
use Build\Csrf;

// Sair só por POST com token (evita que um link externo derrube a sessão).
// Um GET (links antigos) mostra um botão de confirmação.
if (is_post()) {
    Csrf::verify();
    Auth::logout();
    redirect(url('login.php'));
}

if (!Auth::check()) {
    redirect(url('login.php'));
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sair</title>
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
</head>
<body class="login-page">
<main class="login-card">
  <h1>Encerrar sessão?</h1>
  <form method="post" action="<?= e(url('logout.php')) ?>" class="stack">
    <?= Csrf::field() ?>
    <button class="btn btn-primary w-100" type="submit">Sair</button>
    <a class="btn btn-ghost w-100" href="<?= e(url('brazil/adm_menu.php')) ?>">Voltar ao painel</a>
  </form>
</main>
</body>
</html>
