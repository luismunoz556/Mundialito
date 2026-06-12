<?php

if (php_sapi_name() === 'cli-server') {
    $uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $archivo = __DIR__ . $uri;
    if ($uri !== '/' && is_file($archivo)) {
        return false;
    }
}

ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/php_errors.log');
error_reporting(E_ALL);

set_exception_handler(function ($e) {

    error_log(
        '[' . date('Y-m-d H:i:s') . '] ' .
        get_class($e) .
        ': ' . $e->getMessage() .
        ' FILE: ' . $e->getFile() .
        ' LINE: ' . $e->getLine() .
        ' URI: ' . ($_SERVER['REQUEST_URI'] ?? 'CLI')
    );
});

register_shutdown_function(function () {

    $error = error_get_last();

    if ($error !== null) {

        error_log(
            '[FATAL ERROR] ' .
            $error['message'] .
            ' FILE: ' . $error['file'] .
            ' LINE: ' . $error['line'] .
            ' URI: ' . ($_SERVER['REQUEST_URI'] ?? 'CLI') .
            ' IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN')
        );
    }
});

include_once __DIR__ . '/../includes/app.php';

use Controller\LoginController;
use Controller\PrincipalController;
use Controller\PronosticosController;
use MVC\Router;


$router = new Router();

$router->get('/', [PrincipalController::class, 'index']);
$router->get('/login', [LoginController::class, 'login']);
$router->post('/login', [LoginController::class, 'login']);
$router->get('/logout', [LoginController::class, 'logout']);
$router->get('/registro', [LoginController::class, 'registro']);
$router->post('/registro', [LoginController::class, 'registro']);
$router->get('/lista', [PrincipalController::class, 'lista']);
$router->get('/ranking_detalle_usuario', [PrincipalController::class, 'ranking_detalle_usuario']);
$router->get('/pronosticos', [PronosticosController::class, 'index']);
$router->post('/pronosticos', [PronosticosController::class, 'index']);
$router->get('/registro_pronosticos', [PronosticosController::class, 'registro_pronosticos']);
$router->post('/guardar_pronostico', [PronosticosController::class, 'guardar_pronostico']);
$router->get('/marcar_resultados', [PronosticosController::class, 'marcar_resultados']);
$router->post('/marcar_resultados', [PronosticosController::class, 'marcar_resultados']);
$router->get('/actualizar_marcadores', [PronosticosController::class, 'actualizar_marcadores']);
$router->get('/tabla_puntos', [PronosticosController::class, 'tabla_puntos']);
$router->get('/olvidar_password', [LoginController::class, 'olvidar_password']);
$router->post('/olvidar_password', [LoginController::class, 'olvidar_password']);
$router->get('/Argentina', [PrincipalController::class, 'equipos']);
$router->get('/Brasil', [PrincipalController::class, 'equipos']);
$router->get('/Estados Unidos', [PrincipalController::class, 'equipos']);
$router->get('/México', [PrincipalController::class, 'equipos']);
$router->comprobarRutas();