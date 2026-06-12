<?php

namespace Controller;
use MVC\Router;
use Model\Groups;
use Model\PointsUsers;
use Model\Matches;
use Model\ApiMatches;

class PrincipalController {

    public static function index(Router $router) {
        $wcApi = [
            'error' => null,
            'data' => null,
        ];

        try {
            $partido = Matches::PartidomasReciente();

            if ($partido === null || empty($partido->api)) {
                $wcApi['error'] = 'No hay partidos próximos programados.';
            } else {
                $wcApi['data'] = ApiMatches::buscarPorIdApi((int) $partido->api, $partido);
                if ($wcApi['data'] === null) {
                    $wcApi['error'] = 'No se pudo cargar la información del partido en este momento.';
                }
            }
        } catch (\Throwable $e) {
            error_log('PrincipalController::index wcApi: ' . $e->getMessage());
            $wcApi['error'] = 'No se pudo cargar la información del partido en este momento.';
        }

        $router->render('publica/index', [
            'grupos' => Groups::datosParaVista(),
            'wcApi' => $wcApi,
        ]);
    }



    public static function lista(Router $router) {

        $participantes = PointsUsers::tablaGeneral();
        $router->render('publica/lista', [
            'participantes' => $participantes
        ]);
    }

    public static function ranking_detalle_usuario(Router $router): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $idUser = (int) ($_GET['id_user'] ?? 0);
        if ($idUser <= 0) {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Usuario inválido.',
            ]);
            return;
        }

        echo json_encode(PointsUsers::detalleJornadaUsuario($idUser));
    }

    public static function equipos(Router $router) {
        $slug = trim(app_current_path(), '/');
        if ($slug === '') {
            app_redirect('/');
            return;
        }

        $vista = 'publica/equipos/' . $slug;
        $archivo = __DIR__ . '/../views/' . $vista . '.php';
        if (!is_file($archivo)) {
            http_response_code(404);
            echo 'Selección no encontrada';
            return;
        }

        $router->render($vista, [
            'equipoSlug' => $slug,
        ]);
    }
}

