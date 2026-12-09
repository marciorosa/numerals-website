<?php
declare(strict_types=1);

/**
 * Escapa texto para HTML. Entidades já existentes nos dados (ex.: &ccedil; do blog)
 * são mantidas, para não exibir "&amp;ccedil;".
 */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8', false);
}

/** Caminho base da aplicação (ex.: "/" ou "/build-v2/"). */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configured = Build\Env::get('APP_BASE_PATH', '');
    if ($configured !== '') {
        return $base = '/' . trim($configured, '/') . (trim($configured, '/') === '' ? '' : '/');
    }
    $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')) ?: '';
    $root = realpath(APP_ROOT) ?: APP_ROOT;
    $rel = ($docRoot !== '' && strpos($root, $docRoot) === 0) ? substr($root, strlen($docRoot)) : '';
    $rel = trim(str_replace('\\', '/', $rel), '/');
    return $base = '/' . ($rel === '' ? '' : $rel . '/');
}

function url(string $path = '', array $query = []): string
{
    $u = base_path() . ltrim($path, '/');
    if ($query) {
        $u .= '?' . http_build_query($query);
    }
    return $u;
}

/** Endereço completo (https://host/…) de uma página desta instalação. */
function absolute_url(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return ($https ? 'https' : 'http') . '://' . $host . url($path);
}

function asset(string $path): string
{
    $file = APP_ROOT . '/assets/' . $path;
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return url('assets/' . $path) . '?v=' . $v;
}

/** @return never-returns */
function redirect(string $to): void
{
    header('Location: ' . $to, true, 303);
    exit;
}

function req_get(string $key, string $default = ''): string
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function req_post(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? $v : $default;
}

function req_int(string $key, int $default = 0): int
{
    $v = $_POST[$key] ?? $_GET[$key] ?? null;
    if (is_string($v) && preg_match('/^-?\d{1,18}$/', trim($v))) {
        return (int) trim($v);
    }
    return $default;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Converte valores monetários gravados como texto ("1.000,00", "108,96", "1699")
 * em número. Mantém os centavos (o sistema antigo descartava).
 */
function money_parse($value): float
{
    $s = trim(str_replace(['R$', ' ', "\xc2\xa0"], '', (string) ($value ?? '')));
    if ($s === '') {
        return 0.0;
    }
    if (strpos($s, ',') !== false) {
        $s = str_replace('.', '', $s);
        $s = str_replace(',', '.', $s);
    } elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $s)) {
        $s = str_replace('.', '', $s);
    }
    return is_numeric($s) ? (float) $s : 0.0;
}

function money_fmt($value): string
{
    return number_format((float) $value, 2, ',', '.');
}

/** Expressão SQL que converte uma coluna texto em valor numérico (formato brasileiro). */
function sql_money(string $column): string
{
    return "CAST(REPLACE(REPLACE(TRIM($column), '.', ''), ',', '.') AS DECIMAL(15,2))";
}

function date_br(?string $isoDate, bool $withTime = false): string
{
    if ($isoDate === null || $isoDate === '' || strpos($isoDate, '0000-00-00') === 0) {
        return '';
    }
    $ts = strtotime($isoDate);
    if ($ts === false) {
        return (string) $isoDate;
    }
    return date($withTime ? 'd/m/Y H:i:s' : 'd/m/Y', $ts);
}

/** Aceita "AAAA-MM-DD" ou "DD/MM/AAAA"; retorna ISO ou null se inválida. */
function date_parse_input(string $value): ?string
{
    $value = trim($value);
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)) {
        [$y, $mo, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
    } elseif (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $value, $m)) {
        [$d, $mo, $y] = [(int) $m[1], (int) $m[2], (int) $m[3]];
    } else {
        return null;
    }
    return checkdate($mo, $d, $y) ? sprintf('%04d-%02d-%02d', $y, $mo, $d) : null;
}

function month_name_pt(int $month): string
{
    static $names = [1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho',
        'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    return $names[$month] ?? '';
}

/** Dias úteis (seg–sex) entre as datas, como no cálculo do sistema antigo. */
function business_days(string $fromIso, string $toIso): int
{
    // O original avançava um dia antes de testar: conta de (início + 1) até (fim + 1).
    $count = 0;
    $d = strtotime($fromIso . ' +1 day');
    $last = strtotime($toIso . ' +1 day');
    for ($i = 0; $d !== false && $last !== false && $d <= $last && $i < 3700; $i++) {
        $w = (int) date('w', $d);
        if ($w !== 0 && $w !== 6) {
            $count++;
        }
        $d = strtotime('+1 day', $d);
    }
    return max(1, $count); // evita divisão por zero (erro fatal no PHP 8)
}
