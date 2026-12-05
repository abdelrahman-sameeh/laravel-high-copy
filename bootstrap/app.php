<?php

use Core\Container;
use Core\Router;


$bindings = require __DIR__ . '/../config/bindings.php';

$container = new Container($bindings);

$router = new Router($container);


return $router;