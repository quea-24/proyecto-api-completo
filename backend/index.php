<?php
// CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
// FIN CORS 

session_start();

spl_autoload_register(function ($class) {
    $paths = ['config/', 'core/', 'controllers', 'models/'];
    foreach ($paths as $path) {
        $file = __DIR__.'/'. $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once('core/Helpers.php');

$router = new Router();
$router->dispatch();
?>