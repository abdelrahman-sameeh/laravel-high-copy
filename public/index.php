<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\Request;

$router = require __DIR__ . '/../bootstrap/app.php';

$registerRoutes = require __DIR__ . '/../routes/api.php';

$registerRoutes($router);

echo $router->dispatch(new Request());
