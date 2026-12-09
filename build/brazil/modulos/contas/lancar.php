<?php
declare(strict_types=1);

/* Lança (cria de verdade) os pagamentos/recebimentos mensais previstos. Só POST, com token e permissão de inclusão. */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Auth;
use Build\Csrf;
use Build\Recorrentes;
use Build\Session;

Auth::requireLogin();
if (!is_post()) {
    redirect(url('brazil/modulos/contas/apagar.php'));
}
Csrf::verify();

$tipo = req_post('tipo') === 'receber' ? 'receber' : 'pagar';
$voltar = req_post('voltar');
$permitidos = ['brazil/modulos/contas/apagar.php', 'brazil/modulos/contas/areceber.php', 'brazil/modulos/contas/balanco.php'];
$path = (string) parse_url($voltar, PHP_URL_PATH);
$destino = url('brazil/modulos/contas/' . ($tipo === 'receber' ? 'areceber.php' : 'apagar.php'));
foreach ($permitidos as $p) {
    if ($path === url($p)) {
        $q = (string) parse_url($voltar, PHP_URL_QUERY);
        $destino = url($p) . ($q !== '' ? '?' . $q : '');
    }
}

if (!Auth::permissions(Recorrentes::table($tipo))['insert']) {
    Session::flash('error', 'Você não tem permissão para incluir lançamentos.');
    redirect($destino);
}

$itens = req_post('lancar_todos') === '1' ? (array) ($_POST['todos'] ?? []) : (array) ($_POST['itens'] ?? []);
$criados = 0;
foreach (array_slice($itens, 0, 500) as $item) {
    if (is_string($item) && preg_match('/^(\d{1,10})\|(\d{4}-\d{2}-\d{2})$/', $item, $m)) {
        $criados += Recorrentes::lancar($tipo, (int) $m[1], $m[2]) ? 1 : 0;
    }
}
Session::flash($criados ? 'success' : 'info', $criados
    ? $criados . ' lançamento(s) mensal(is) criado(s) como "a confirmar".'
    : 'Nada foi lançado (já existiam no mês).');
redirect($destino);
