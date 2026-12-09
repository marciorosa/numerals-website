<?php
declare(strict_types=1);

/*
 * Instalação: cria o primeiro usuário administrador.
 * Só funciona enquanto não existe nenhum usuário e exige o INSTALL_TOKEN do .env
 * (assim ninguém de fora cria o administrador antes de você). Depois de usar, apague este arquivo.
 */

require __DIR__ . '/app/bootstrap.php';

use Build\Auth;
use Build\Csrf;
use Build\Db;
use Build\Env;

header('Content-Type: text/html; charset=UTF-8');

$checks = [];
$checks[] = ['PHP 8.0 ou mais novo (atual: ' . PHP_VERSION . ')', PHP_VERSION_ID >= 80000];
$checks[] = ['Arquivo .env encontrado', Env::file() !== null];

$tabelas = false;
$usuarios = 0;
$dbErro = '';
try {
    $tabelas = Db::tableExists('admin_usuario') && Db::tableExists('admin_tabela') && Db::tableExists('news_envio_diario');
    $usuarios = $tabelas ? (int) Db::value('SELECT COUNT(*) FROM admin_usuario') : 0;
} catch (Throwable $ex) {
    $dbErro = 'Não foi possível conectar ao banco: confira DB_HOST, DB_NAME, DB_USER e DB_PASS no .env.';
}
$checks[] = ['Conexão com o banco', $dbErro === ''];
$checks[] = ['Banco importado (banco/build-banco-limpo.sql)', $tabelas];
$checks[] = ['Coluna de senha segura (adu_senha_hash)', $tabelas && Auth::hashColumnExists()];
$uploadDir = rtrim(Env::get('UPLOAD_DIR', '') ?: APP_ROOT . '/upload', '/');
$checks[] = ['Pasta de upload gravável (' . basename($uploadDir) . ')', is_dir($uploadDir) && is_writable($uploadDir)];
$token = trim(Env::get('INSTALL_TOKEN', ''));
$checks[] = ['INSTALL_TOKEN definido no .env (mínimo 16 caracteres)', strlen($token) >= 16];

$pronto = !in_array(false, array_column(array_slice($checks, 0, 5), 1), true) && strlen($token) >= 16;
$concluido = $tabelas && $usuarios > 0;

$erros = [];
$ok = false;
$v = ['nome' => '', 'login' => ''];

if (!$concluido && $pronto && is_post()) {
    Csrf::verify();
    $v['nome'] = trim(req_post('nome'));
    $v['login'] = trim(req_post('login'));
    $senha = req_post('senha');
    if (!hash_equals($token, req_post('token'))) {
        $erros[] = 'Código de instalação incorreto (é o INSTALL_TOKEN do .env).';
    }
    if ($v['nome'] === '' || mb_strlen($v['nome']) > 50) {
        $erros[] = 'Informe o nome (até 50 caracteres).';
    }
    if (!preg_match('/^[A-Za-z0-9._@-]{3,20}$/', $v['login'])) {
        $erros[] = 'Login: de 3 a 20 caracteres, só letras sem acento, números, ponto, hífen, _ ou @.';
    }
    if (mb_strlen($senha) < 10) {
        $erros[] = 'A senha precisa ter pelo menos 10 caracteres.';
    } elseif (!hash_equals($senha, req_post('senha2'))) {
        $erros[] = 'A confirmação não é igual à senha.';
    }
    if (!$erros) {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            // Confere de novo dentro da transação: só cria se ainda não houver nenhum usuário.
            if ((int) Db::value('SELECT COUNT(*) FROM admin_usuario FOR UPDATE') > 0) {
                $pdo->rollBack();
                $concluido = true;
            } else {
                Db::run(
                    'INSERT INTO admin_usuario (adg_codigo, adu_nome, adu_login, adu_senha, ' . Auth::HASH_COLUMN . ', adu_ativo) VALUES (1, ?, ?, NULL, ?, 1)',
                    [$v['nome'], $v['login'], password_hash($senha, PASSWORD_DEFAULT)]
                );
                $pdo->commit();
                $ok = $concluido = true;
            }
        } catch (Throwable $ex) {
            $pdo->rollBack();
            error_log('[build-v2] instalar: ' . $ex->getMessage());
            $erros[] = 'Não foi possível criar o usuário. Veja o log de erros do PHP.';
        }
    }
}
if ($concluido && !$ok) {
    http_response_code(403);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Instalação · <?= e(Env::get('APP_NAME', 'Build')) ?></title>
<link rel="icon" href="<?= e(url('assets/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
<script src="<?= e(asset('app.js')) ?>" defer></script>
</head>
<body class="login-page">
<main class="login-card">
  <div class="login-head">
    <span class="brand-mark lg"><?= e(Env::get('APP_NAME', 'Build')) ?></span>
    <div><h1>Instalação</h1><p class="muted">Primeiro usuário administrador</p></div>
  </div>

<?php if ($ok): ?>
  <div class="alert alert-success" role="status">Administrador criado. <strong>Agora apague o arquivo instalar.php</strong> do servidor e o INSTALL_TOKEN do .env.</div>
  <a class="btn btn-primary w-100" href="<?= e(url('login.php')) ?>">Ir para o login</a>
<?php elseif ($concluido): ?>
  <div class="alert alert-info" role="status">A instalação já foi concluída. Apague o arquivo instalar.php do servidor.</div>
  <a class="btn btn-primary w-100" href="<?= e(url('login.php')) ?>">Ir para o login</a>
<?php else: ?>
  <ul class="stack" style="list-style:none;padding:0;margin:0 0 16px">
    <?php foreach ($checks as [$rotulo, $passou]): ?>
    <li><span class="pill <?= $passou ? 'pill-on' : 'pill-off' ?>"><?= $passou ? 'OK' : 'Falta' ?></span> <?= e($rotulo) ?></li>
    <?php endforeach; ?>
  </ul>
  <?php if ($dbErro !== ''): ?><div class="alert alert-error" role="alert"><?= e($dbErro) ?></div><?php endif; ?>
  <?php if (!$pronto): ?>
    <div class="alert alert-info" role="note">Resolva os itens marcados como "Falta" e recarregue a página. O passo a passo está no LEIA-ME da instalação.</div>
  <?php else: ?>
    <?php foreach ($erros as $er): ?><div class="alert alert-error" role="alert"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" action="<?= e(url('instalar.php')) ?>" class="stack" novalidate>
      <?= Csrf::field() ?>
      <div class="field"><label for="token">Código de instalação (INSTALL_TOKEN)</label>
        <input type="password" id="token" name="token" autocomplete="off" required maxlength="200"></div>
      <div class="field"><label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="<?= e($v['nome']) ?>" required maxlength="50" autocomplete="name"></div>
      <div class="field"><label for="login">Login</label>
        <input type="text" id="login" name="login" value="<?= e($v['login']) ?>" required maxlength="20" autocomplete="username" autocapitalize="none" spellcheck="false"></div>
      <div class="field"><label for="senha">Senha (mínimo 10 caracteres)</label>
        <input type="password" id="senha" name="senha" required minlength="10" maxlength="200" autocomplete="new-password"></div>
      <div class="field"><label for="senha2">Confirme a senha</label>
        <input type="password" id="senha2" name="senha2" required minlength="10" maxlength="200" autocomplete="new-password"></div>
      <button class="btn btn-primary w-100" type="submit">Criar administrador</button>
    </form>
  <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>
