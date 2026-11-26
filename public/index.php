<?php
require '../bootstrap.php';
require __DIR__ . '/../vendor/autoload.php';
use app\classes\Uri;
use core\Controller;
use Core\Router;
require  '../config.php';
//dd(app\classes\Uri::uri());
/*
try {

    $controller = new Controller;
    $load_result = $controller->load();
    dd($load_result);
} catch (Exception $e) {

    dd($e->getMessage());
}
    */
$router = new Router();
$router -> run();
//$method = new Method;
//$method ->$getmethod();

//$parameters = new Parameters;
//$Parameters ->$getparameters();

//$controller -> $method($parameters);
