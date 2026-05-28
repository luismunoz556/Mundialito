<?php

namespace MVC;



class Router {
    public array $getRoutes = [];
    public array $postRoutes = [];

    public function get($url, $fn)
    {
        $this->getRoutes[$url] = $fn;
    }

    public function post($url, $fn)
    {
        $this->postRoutes[$url] = $fn;
    }

    public function render($view, $datos = [], $layout = 'layaout_publica'){
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $baseUrl = str_replace('\\', '/', dirname($script));
        if ($baseUrl === '/' || $baseUrl === '.') {
            $baseUrl = '';
        }
        $datos['baseUrl'] = rtrim($baseUrl, '/');
        foreach ($datos as $key => $value) {
            $$key = $value;  // Doble signo de dolar significa: variable variable, básicamente nuestra variable sigue siendo la original, pero al asignarla a otra no la reescribe, mantiene su valor, de esta forma el nombre de la variable se asigna dinamicamente
        }
        ob_start();
        include_once __DIR__ . "/views/$view.php";
        $contenido = ob_get_clean();
        include_once __DIR__ . "/views/{$layout}.php";
    }

    public function comprobarRutas(){
        $urlActual = $_SERVER['PATH_INFO'] ?? '/';
        $metodo = $_SERVER['REQUEST_METHOD'];
        if($metodo === 'GET'){
            $fn = $this->getRoutes[$urlActual] ?? null;
            if($fn){
                call_user_func($fn, $this);
            } else {
                echo "Página no encontrada";
            }
        } else {
            $fn = $this->postRoutes[$urlActual] ?? null;
            if($fn){
                call_user_func($fn, $this);
            } else {
                echo "Página no encontrada";
            }
        }
    }

}