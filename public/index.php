<?php
require __DIR__ . '/../vendor/autoload.php';
require '../bootstrap.php';


use app\classes\Uri;
use core\Controller;
use Core\Router;


$router = new Router();
$router->run();
