<?php

use App\Controllers\TodoController;
use Core\Router;


return function(Router $router){

  $router->get('/api/users', [TodoController::class, 'show']);



};


