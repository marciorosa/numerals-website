<?php
declare(strict_types=1);

/* Cidades de um estado (usado pelo campo Cidade). Antes devolvia XML via POST; agora JSON, com login. */

require dirname(__DIR__, 2) . '/app/bootstrap.php';

use Build\Auth;
use Build\Db;
use Build\Form;

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: private, max-age=3600');

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autenticado']);
    exit;
}

$estado = req_int('estado', 0);
$rows = $estado > 0
    ? Db::all('SELECT cid_codigo, cid_Nome FROM admin_cidades WHERE est_codigo = ? ORDER BY cid_Ordem DESC, cid_Nome', [$estado])
    : [];

echo json_encode(array_map(static fn ($r) => [
    'codigo' => (int) $r['cid_codigo'],
    'descricao' => Form::cityName((string) $r['cid_Nome']),
], $rows), JSON_UNESCAPED_UNICODE);
