<?php 
include('funcDatas.php');
require_once __DIR__ . '/blog.php';
ini_set('display_errors', 'Off');

error_reporting(E_ALL ^ E_WARNING); 
date_default_timezone_set("America/Sao_Paulo");


    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 

register_globals();

ini_set('memory_limit','128M');

/*
 * Configuração lida do .env no mesmo padrão do Build (painel):
 *  1. variável de ambiente BUILD_ENV_FILE (caminho completo);
 *  2. build-private/.env subindo de 1 a 5 níveis a partir da pasta do site, fora da raiz web
 *     (ex.: ~/domains/numerals.com.br/build-private/.env, ao lado do public_html);
 *  3. ~/build-private/.env (pasta da conta).
 * Assim o site usa o mesmo banco configurado para o Build.
 */
if (!function_exists('numerals_env')) {
    function numerals_env_load() {
        static $vars = null;
        if ($vars !== null) return $vars;
        $vars = array();
        $siteRoot = dirname(__DIR__);
        $candidates = array();
        $fromEnv = getenv('BUILD_ENV_FILE');
        if (is_string($fromEnv) && $fromEnv !== '') $candidates[] = $fromEnv;
        $docRoot = realpath((string) (isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '')) ?: '';
        for ($n = 1; $n <= 5; $n++) {
            $dir = dirname($siteRoot, $n);
            $real = realpath($dir) ?: $dir;
            if ($docRoot !== '' && strpos($real . '/', rtrim($docRoot, '/') . '/') === 0) continue;
            $candidates[] = $dir . '/build-private/.env';
            if ($dir === '/' || $dir === '.') break;
        }
        $home = getenv('HOME');
        if (is_string($home) && $home !== '') $candidates[] = rtrim($home, '/') . '/build-private/.env';
        if (preg_match('#^(/home\d*/[^/]+)/#', $siteRoot, $m)) $candidates[] = $m[1] . '/build-private/.env';
        foreach (array_unique($candidates) as $path) {
            if (!is_file($path) || !is_readable($path)) continue;
            foreach (preg_split('/\R/', (string) file_get_contents($path)) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
                list($k, $v) = explode('=', $line, 2);
                $k = trim($k); $v = trim($v);
                if (strlen($v) >= 2 && ($v[0] === '"' || $v[0] === "'") && substr($v, -1) === $v[0]) {
                    $q = $v[0]; $v = substr($v, 1, -1);
                    if ($q === '"') $v = str_replace(array('\\n', '\\"'), array("\n", '"'), $v);
                }
                if (preg_match('/^[A-Z][A-Z0-9_]*$/', $k)) $vars[$k] = $v;
            }
            break;
        }
        return $vars;
    }
    function numerals_env($key, $default = '') {
        $vars = numerals_env_load();
        if (isset($vars[$key]) && $vars[$key] !== '') return $vars[$key];
        $v = getenv($key);
        return (is_string($v) && $v !== '') ? $v : $default;
    }
}

// Diagnóstico: SITE_DEBUG=true no .env mostra os erros do PHP na página (desligue depois).
if (in_array(strtolower(numerals_env('SITE_DEBUG', 'false')), array('1', 'true', 'sim', 'on'), true)) {
    ini_set('display_errors', 'On');
    error_reporting(E_ALL);
}

// Banco: mesmas variáveis do Build
$host = numerals_env('DB_HOST', 'localhost');
$port = (int) numerals_env('DB_PORT', '0') ?: null;
$user = numerals_env('DB_USER');
$pswd = numerals_env('DB_PASS');
$db   = numerals_env('DB_NAME');

// Site: variáveis SITE_* (opcionais) para não conflitar com APP_* do Build
$cliente = numerals_env('SITE_NAME', 'Numerals');
$server  = numerals_env('SITE_SERVER_URL', 'https://bm.numerals.com.br/');
$url     = numerals_env('SITE_URL', 'https://numerals.com.br/');
// Imagens e vídeos do site (pasta upload/ do próprio site, a mesma onde o painel grava os posts)
$upload_url = rtrim(numerals_env('SITE_UPLOAD_URL', $url . 'upload/'), '/') . '/';

$padrao_dir = numerals_env('SITE_DIR', dirname(__DIR__) . '/');
$upload_dir = $padrao_dir."/upload";
$upload_dir_imagem = $padrao_dir."/upload";
$upload_virtual = "/upload";

?>