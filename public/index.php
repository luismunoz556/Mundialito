<?php

if (php_sapi_name() === 'cli-server') {
    $uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $archivo = __DIR__ . $uri;
    if ($uri !== '/' && is_file($archivo)) {
        return false;
    }
}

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