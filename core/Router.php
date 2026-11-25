<?php

namespace Core;

class Router {
   //função para tratamento de excessões
    public function run() {
        $url = $_GET['url'] ?? '';
        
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
