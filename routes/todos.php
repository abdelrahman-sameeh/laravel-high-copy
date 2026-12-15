<?php

use App\Controllers\TodoController;
use App\Middlewares\LoggingMiddleware;
use Core\Contracts\RequestInterface;
use Core\Response;
use Core\Router;


return function(Router $router){

  $router->middlewares(LoggingMiddleware::class)->get('/api/todos', [TodoController::class, 'show']);


  $router->get("/api/test", function(RequestInterface $request){
    return (new Response())->json(['data']);
  });


};


