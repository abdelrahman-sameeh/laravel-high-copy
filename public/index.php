<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\ExceptionHandler;
use Core\Request;

try {

  $router = require __DIR__ . '/../bootstrap/app.php';
  $registerRoutes = require __DIR__ . '/../routes/api.php';
  $registerRoutes($router);
  $router->dispatch(new Request());

} catch (Throwable $e) {

  $exceptionHandler = new ExceptionHandler();
  $exceptionHandler->handle($e);

}