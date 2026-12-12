<?php

use App\Controllers\TodoController;
use App\Middlewares\LoggingMiddleware;
use Core\Router;


return function(Router $router){

  $router->middlewares(LoggingMiddleware::class)->get('/api/todos', [TodoController::class, 'show']);



};


