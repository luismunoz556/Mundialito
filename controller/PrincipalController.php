<?php

namespace Controller;
use MVC\Router;
use Model\Groups;
use Model\PointsUsers;

class PrincipalController {

    public static function index(Router $router) {
        $router->render('publica/index', [
            'grupos' => Groups::datosParaVista(),
        ]);
    }



    public static function lista(Router $router) {

        $participantes = PointsUsers::tablaGeneral();
        $router->render('publica/lista', [
            'participantes' => $participantes
        ]);
    }
}

