<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

define('LARAVEL_START', microtime(true));
define('LARAVEL_PUBLIC_PATH', __DIR__);

if (file_exists(__DIR__.'/.upgrade')) {
    echo "We are upgrading our systems. Apologies for any inconvenience.";
    exit();
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our application. We just need to utilize it! We'll simply require it
| into the script here so that we don't have to worry about manual
| loading any of our classes later on. It feels great to relax.
|
*/
if (version_compare(phpversion(), '8.2.0', '<')) {
    header('Location:http://'.$_SERVER['HTTP_HOST'].'/error.html');
    exit();
}

/*
| M&C: localiza a pasta tokenlite_app. O normal é ela ficar ao lado da pasta pública
| (../tokenlite_app). Em subdomínios da Hostinger e de outras hospedagens, a pasta
| pública fica um ou dois níveis mais fundo (ex.: public_html/token), então também
| procuramos em ../../tokenlite_app e ../../../tokenlite_app.
| Por segurança, uma tokenlite_app dentro de uma public_html (acessível pela web) é recusada.
*/
$mc_app_dir = null;
$mc_procurados = [];
foreach (['/..', '/../..', '/../../..'] as $mc_nivel) {
    $mc_dir = realpath(__DIR__.$mc_nivel);
    if ($mc_dir === false) {
        continue;
    }
    $mc_dir .= '/tokenlite_app';
    $mc_procurados[] = $mc_dir;
    if (file_exists($mc_dir.'/vendor/autoload.php')) {
        $mc_app_dir = $mc_dir;
        break;
    }
}

if ($mc_app_dir === null) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<h3>M&amp;C Token: a pasta tokenlite_app não foi encontrada</h3>';
    echo '<p>Envie a pasta <b>tokenlite_app</b> completa (com a pasta <b>vendor</b>) para fora da pasta pública. Procuramos em:</p><ul>';
    foreach ($mc_procurados as $mc_p) {
        echo '<li><code>'.htmlspecialchars($mc_p).'</code></li>';
    }
    echo '</ul>';
    exit();
}

if (preg_match('#/(public_html|www|htdocs|httpdocs)(/|$)#', substr($mc_app_dir, 0, -strlen('/tokenlite_app')))) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<h3>M&amp;C Token: a pasta tokenlite_app está numa área pública</h3>';
    echo '<p>Ela foi encontrada em <code>'.htmlspecialchars($mc_app_dir).'</code>, que pode ser acessada pela internet. ';
    echo 'Mova-a para fora de <b>public_html</b> (ao lado dela) e recarregue a página.</p>';
    exit();
}

require $mc_app_dir.'/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Turn On The Lights
|--------------------------------------------------------------------------
|
| We need to illuminate PHP development, so let us turn on the lights.
| This bootstraps the framework and gets it ready for use, then it
| will load up this application so that we can run it and send
| the responses back to the browser and delight our users.
|
*/

$app = require_once $mc_app_dir.'/bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request
| through the kernel, and send the associated response back to
| the client's browser allowing them to enjoy the creative
| and wonderful application we have prepared for them.
|
*/

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
