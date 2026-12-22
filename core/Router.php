<?php

namespace Core;

class Router {
   //função para tratamento de excessões
    public function run() {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $url = $_GET['url'] ?? trim($path, '/');
        $url = $url !== '' ? $url : 'home';
        
        // Remove "projetoenzo/" ou "public/" caso o servidor envie o nome da pasta
        $url = preg_replace('#^(projetoenzo|public)/?#i', '', trim($url, '/'));

        $url = explode('/', $url);

        $controllerName = 'App\\Controllers\\' . ucfirst($url[0]) . 'Controller';
        $methodName = $url[1] ?? 'index';

        if (class_exists($controllerName)) {
            $controller = new $controllerName();

            if (method_exists($controller, $methodName)) {
                $controller->$methodName();
            } else {
                echo "Método '$methodName' não encontrado!";
            }
        } else {
            echo "Controller '$controllerName' não encontrado!";
        }
    }
}
