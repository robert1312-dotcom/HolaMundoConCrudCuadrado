<?php
// public/index.php
declare(strict_types=1);
require __DIR__ . '/../config/config.php';
spl_autoload_register(function($class){
    foreach ([__DIR__.'/../core', __DIR__.'/../app/Controllers', __DIR__.'/../app/Models'] as $b) {
        $f = $b . '/' . $class . '.php'; if (file_exists($f)) { require $f; return; }
    }
});
if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0777, true); }
// public/index.php (después del autoload y antes de definir rutas)
$basePath = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$router = new Router($basePath);

//$router = new Router();
$router->get('/', [CuadradoController::class, 'index']);
$router->get('/cuadrados', [CuadradoController::class, 'index']);
$router->get('/cuadrados/create', [CuadradoController::class, 'create']);
$router->post('/cuadrados/store', [CuadradoController::class, 'store']);
$router->get('/cuadrados/show', [CuadradoController::class, 'show']);
$router->get('/cuadrados/edit', [CuadradoController::class, 'edit']);
$router->post('/cuadrados/update', [CuadradoController::class, 'update']);
$router->post('/cuadrados/delete', [CuadradoController::class, 'delete']);
$router->dispatch();
