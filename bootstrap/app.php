<?php

use Core\Container;
use Core\Pipeline\Pipeline;
use Core\Router;


$bindings = require __DIR__ . '/../config/bindings.php';

$container = new Container($bindings);

$pipeline = new Pipeline($container);

$router = new Router($container, $pipeline);

return $router;