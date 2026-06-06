<?php

namespace Controller;

use MVC\Router;
use Model\Usuario;


class LoginController {
    public static function login(Router $router) {
        
        
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!Usuario::validarEmail($email)) {
            } else {
                $usuario = Usuario::where('email', $email);

                if (!$usuario) {
                    Usuario::setAlerta('error', 'Email o contraseña incorrectos');
                } elseif ((int) $usuario->admin === 0 && !Usuario::validarAprobado($usuario->aprobado)) {
                } elseif (password_verify($password, $usuario->password)) {
                    $_SESSION['id'] = $usuario->id;
                    $_SESSION['nombre'] = $usuario->nombre;
                    $_SESSION['email'] = $usuario->email;
                    $_SESSION['admin'] = $usuario->admin;
                    $_SESSION['aprobado'] = $usuario->aprobado;
                    $_SESSION['puntos'] = $usuario->puntos;
                    $_SESSION['pago'] = $usuario->pago;
                    app_redirect('/pronosticos');
                } else {
                    Usuario::setAlerta('error', 'Email o contraseña incorrectos');
                }
            }
        }
        $alertas = Usuario::getAlertas();
        $router->render('Login/login', ['alertas' => $alertas]);
}



    public static function registro(Router $router) {
        $usuario = new Usuario();
        if($_SERVER['REQUEST_METHOD'] === 'POST') {   
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            if (!Usuario::validarEmail($email)) {
            }
            else{    
            //debuguear($_POST);
            $usuario->sincronizar($_POST);
            $usuario-> puntos = 0;
            $usuario-> admin = 0;
            $usuario->aprobado = 0;
            $usuario->pago = 0;
            $password = password_hash($usuario->password, PASSWORD_BCRYPT);
            $usuario->password = $password;
            $alertas = $usuario->validar();
           // debuguear($alertas);
            if(empty($alertas)) {
                $usuario->guardar();
                Usuario::setAlerta('success', 'Usuario creado correctamente a la espera de aprobación');
                app_redirect('/registro?exito=1');
            }
        
        }
    }

        $alertas = $usuario->getAlertas();
        $router->render('Login/registro', 
        ['usuario' => $usuario, 'alertas' => $alertas]);
    
   
   
   
    }

    public static function logout(Router $router) {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        app_redirect('/login');
    }

    public static function olvidar_password(Router $router) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
            $nuevaPassword = isset($_POST['nueva_password']) ? (string) $_POST['nueva_password'] : '';

            if ($email === '') {
                Usuario::setAlerta('error', 'El email es obligatorio');
            } else {
                $usuario = Usuario::where('email', $email);
                if (!$usuario) {
                    Usuario::setAlerta('error', 'El email no está registrado');
                } elseif (trim($nuevaPassword) === '') {
                    Usuario::setAlerta('error', 'La contraseña no puede estar vacía');
                } else {
                    $usuario->password = password_hash($nuevaPassword, PASSWORD_BCRYPT);
                    $usuario->guardar();
                    app_redirect('/login?reset=1');
                }
            }
        }

        $alertas = Usuario::getAlertas();
        $router->render('Login/olvidar_password', ['alertas' => $alertas]);
    }

}