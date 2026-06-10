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
            }
        } catch (\Throwable $e) {
            $wcApi['error'] = $e->getMessage();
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
}

