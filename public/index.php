<?php
require_once __DIR__ . '/../vendor/autoload.php';


use Core\Exceptions\ExceptionHandler;
use Core\Request;



try {

  $router = require __DIR__ . '/../bootstrap/app.php';
  $registerRoutes = require __DIR__ . '/../routes/api.php';
  $registerRoutes($router);
  $response = $router->dispatch(new Request());
  $response->send();

} catch (Throwable $e) {

  $exceptionHandler = new ExceptionHandler();
  $exceptionHandler->handle($e);

}