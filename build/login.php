<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

use Build\Auth;
use Build\Csrf;
use Build\Env;
use Build\Session;

if (Auth::check()) {
    redirect(url('brazil/adm_menu.php'));
}

$error = '';
$login = '';
if (is_post()) {
    Csrf::verify();
    // Mesmos nomes de campo do login antigo: "id" e "senha".
    $login = req_post('id');
    $result = Auth::attempt($login, req_post('senha'));
    if ($result === true) {
        redirect(url('brazil/adm_menu.php'));
    }
    $error = $result;
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Entrar · <?= e(Env::get('APP_NAME', 'Build')) ?></title>
<link rel="icon" href="<?= e(url('assets/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
<script src="<?= e(asset('app.js')) ?>" defer></script>
</head>
<body class="login-page">
<main class="login-card">
  <div class="login-head">
    <span class="brand-mark lg"><?= e(Env::get('APP_NAME', 'Build')) ?></span>
    <div>
      <h1><?= e(Env::get('APP_BRAND', 'Build')) ?></h1>
      <p class="muted" data-clock aria-live="off"></p>
    </div>
  </div>
  <?php foreach (Session::takeFlash() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="<?= e(url('login.php')) ?>" class="stack" novalidate>
    <?= Csrf::field() ?>
    <div class="field">
      <label for="id">Login</label>
      <input type="text" id="id" name="id" value="<?= e($login) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus maxlength="64">
    </div>
    <div class="field">
      <label for="senha">Senha</label>
      <div class="input-group">
        <input type="password" id="senha" name="senha" autocomplete="current-password" required maxlength="200">
        <button type="button" class="btn btn-ghost" data-toggle-password="senha" aria-label="Mostrar senha">Mostrar</button>
      </div>
    </div>
    <button class="btn btn-primary w-100" type="submit">Entrar</button>
  </form>
</main>
</body>
</html>
