<?php
declare(strict_types=1);

/*
 * Envio de arquivos dos formulários (substitui o UploadHandler do jQuery File Upload,
 * que aceitava qualquer extensão — inclusive .php — e não exigia login).
 * Resposta no mesmo formato: {"files":[{"name":"...","url":"..."}]}.
 */

require dirname(__DIR__, 3) . '/app/bootstrap.php';

use Build\Auth;
use Build\Csrf;
use Build\Env;

header('Content-Type: application/json; charset=UTF-8');

$fail = static function (int $code, string $msg): void {
    http_response_code($code);
    echo json_encode(['files' => [], 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
};

if (!is_post()) {
    $fail(405, 'Método não permitido.');
}
if (!Auth::check()) {
    $fail(401, 'Não autenticado.');
}
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_token'] ?? null);
if (!Csrf::valid(is_string($token) ? $token : null)) {
    $fail(419, 'Sessão expirada. Recarregue a página.');
}

$allowed = [
    'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
    'audio' => ['mp3', 'm4a', 'ogg', 'wav', 'aac'],
    'file' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt', 'zip', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'mp3', 'mp4'],
];
$kind = isset($_POST['kind']) && is_string($_POST['kind']) && isset($allowed[$_POST['kind']]) ? $_POST['kind'] : 'file';

$dir = rtrim(Env::get('UPLOAD_DIR', '') ?: APP_ROOT . '/upload', '/');
if ($dir === '' || !is_dir($dir) || !is_writable($dir)) {
    $fail(500, 'Pasta de upload não configurada (UPLOAD_DIR).');
}
$maxBytes = Env::int('UPLOAD_MAX_MB', 20) * 1024 * 1024;

$f = $_FILES['files'] ?? null;
if (!is_array($f) || !isset($f['name'])) {
    $fail(400, 'Nenhum arquivo enviado.');
}
// Aceita "files[]" (formato do plugin antigo) ou "files".
$name = is_array($f['name']) ? (string) ($f['name'][0] ?? '') : (string) $f['name'];
$tmp = is_array($f['tmp_name']) ? (string) ($f['tmp_name'][0] ?? '') : (string) $f['tmp_name'];
$err = is_array($f['error']) ? (int) ($f['error'][0] ?? UPLOAD_ERR_NO_FILE) : (int) $f['error'];
$size = is_array($f['size']) ? (int) ($f['size'][0] ?? 0) : (int) $f['size'];

if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
    $fail(400, $err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE ? 'Arquivo grande demais.' : 'Falha no envio do arquivo.');
}
if ($size <= 0 || $size > $maxBytes) {
    $fail(400, 'Arquivo grande demais (máximo ' . Env::int('UPLOAD_MAX_MB', 20) . ' MB).');
}

// Nome seguro: sem caminho, sem acentos/espaços estranhos, extensão da lista permitida.
$base = pathinfo(basename(str_replace('\\', '/', $name)), PATHINFO_FILENAME);
$ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed[$kind], true)) {
    $fail(400, 'Tipo de arquivo não permitido (.' . $ext . '). Permitidos: ' . implode(', ', $allowed[$kind]) . '.');
}
$base = strtr($base, [
    'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'é' => 'e', 'ê' => 'e', 'è' => 'e', 'ë' => 'e',
    'í' => 'i', 'î' => 'i', 'ì' => 'i', 'ï' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ò' => 'o', 'ö' => 'o',
    'ú' => 'u', 'û' => 'u', 'ù' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n',
    'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'É' => 'E', 'Ê' => 'E', 'È' => 'E', 'Ë' => 'E',
    'Í' => 'I', 'Î' => 'I', 'Ì' => 'I', 'Ï' => 'I', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ò' => 'O', 'Ö' => 'O',
    'Ú' => 'U', 'Û' => 'U', 'Ù' => 'U', 'Ü' => 'U', 'Ç' => 'C', 'Ñ' => 'N',
]);
$base = trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '-', $base), '.-');
$base = substr($base !== '' ? $base : 'arquivo', 0, 100);

// Imagens: confere o conteúdo real (não só a extensão). SVG: recusa scripts embutidos.
if ($kind === 'image' || in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
    if ($ext === 'svg') {
        $svg = (string) file_get_contents($tmp, false, null, 0, 2 * 1024 * 1024);
        if (stripos($svg, '<svg') === false || preg_match('/<script|on[a-z]+\s*=|javascript:|<foreignObject/i', $svg)) {
            $fail(400, 'SVG inválido ou com conteúdo ativo.');
        }
    } elseif (@getimagesize($tmp) === false) {
        $fail(400, 'O arquivo não é uma imagem válida.');
    }
}

$final = $base . '.' . $ext;
for ($i = 1; file_exists($dir . '/' . $final) && $i < 1000; $i++) {
    $final = $base . '-' . $i . '.' . $ext;
}
if (!move_uploaded_file($tmp, $dir . '/' . $final)) {
    $fail(500, 'Não foi possível salvar o arquivo.');
}
@chmod($dir . '/' . $final, 0644);

echo json_encode(['files' => [[
    'name' => $final,
    'size' => $size,
    'url' => rtrim(Env::get('UPLOAD_URL', '') ?: url('upload/'), '/') . '/' . rawurlencode($final),
]]], JSON_UNESCAPED_UNICODE);
