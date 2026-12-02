<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\Request;
use Core\Router;


$router = new Router();
$request = new Request();

$registerRoutes = require __DIR__ . '/../routes/api.php';

$registerRoutes($router);

echo $router->dispatch(new Request());


