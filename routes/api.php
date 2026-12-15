<?php

use Core\Router;

return function (Router $router) {
  /***
   * create file in routes 
   * /routes/
          /todos.php
    and insert name of file to files array
    $files = [
      'todos.php'
    ];
  */       
  $files = [
    'todos.php'
  ];

  foreach ($files as $file) {
    $register = require __DIR__ . '/' . $file;
    $register($router);
  }

};






