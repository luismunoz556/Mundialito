<?php

namespace Controller;

use MVC\Router;
use Model\Usuario;


class LoginController {
    public static function login(Router $router) {
        
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            /** @var Usuario|null $usuario */
            $usuario = Usuario::where('email', $_POST['email']);
            if($usuario) {
                if(password_verify($_POST['password'], $usuario->password)) {
                    session_start();
                    $_SESSION['id'] = $usuario->id;
                    $_SESSION['nombre'] = $usuario->nombre;
                    $_SESSION['email'] = $usuario->email;
                    $_SESSION['admin'] = $usuario->admin;
                    $_SESSION['aprobado'] = $usuario->aprobado;
                    $_SESSION['puntos'] = $usuario->puntos;
                    header('Location: /pronosticos');
                } else {
                    Usuario::setAlerta('error', 'Email o contraseña incorrectos');
                }
            } else {
                Usuario::setAlerta('error', 'Email o contraseña incorrectos');  
            }
        }
        $alertas = Usuario::getAlertas();
        $router->render('Login/login', ['alertas' => $alertas]);
}



    public static function registro(Router $router) {
        /** @var Usuario $usuario */
        $usuario = new Usuario();
        if($_SERVER['REQUEST_METHOD'] === 'POST') {            
            //debuguear($_POST);
            $usuario->sincronizar($_POST);
            $usuario-> puntos = 0;
            $usuario-> admin = 0;
            $usuario-> aprobado = 0;
            $password = password_hash($usuario->password, PASSWORD_BCRYPT);
            $usuario->password = $password;
            $alertas = $usuario->validar();
           // debuguear($alertas);
            if(empty($alertas)) {
                $usuario->guardar();
                Usuario::setAlerta('success', 'Usuario creado correctamente');
                header('Location: /registro?exito=1');
            }
        }
        $alertas = $usuario->getAlertas();
        $router->render('Login/registro', 
        ['usuario' => $usuario, 'alertas' => $alertas]);
    
   
   
   
    }

    public static function logout(Router $router) {
        session_start();
        $_SESSION = [];
        header('Location: /login');
    }

    public static function olvidar_password(Router $router) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
            $nuevaPassword = isset($_POST['nueva_password']) ? (string) $_POST['nueva_password'] : '';

            if ($email === '') {
                Usuario::setAlerta('error', 'El email es obligatorio');
            } else {
                /** @var Usuario|null $usuario */
                $usuario = Usuario::where('email', $email);
                if (!$usuario) {
                    Usuario::setAlerta('error', 'El email no está registrado');
                } elseif (trim($nuevaPassword) === '') {
                    Usuario::setAlerta('error', 'La contraseña no puede estar vacía');
                } else {
                    $usuario->password = password_hash($nuevaPassword, PASSWORD_BCRYPT);
                    $usuario->guardar();
                    header('Location: /login?reset=1');
                    return;
                }
            }
        }

        $alertas = Usuario::getAlertas();
        $router->render('Login/olvidar_password', ['alertas' => $alertas]);
    }

}