<?php

use Core\Router;

return function (Router $router) {
  $files = [
    'todos.php'
  ];

  foreach ($files as $file) {
    $register = require __DIR__ . '/' . $file;
    $register($router);
  }

};






