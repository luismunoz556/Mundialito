<?php

namespace Controller;

use MVC\Router;
use Model\PointsUsers;




class PrincipalController {
    public static function index(Router $router) {
        $router->render('publica/index', []);
        
    }

    public static function lista(Router $router) {
        $participantes = PointsUsers::tablaGeneral();

        $router->render('publica/lista', [
            'participantes' => $participantes
        ]);
    }
}