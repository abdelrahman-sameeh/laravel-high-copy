<?php

namespace App\Controllers;

use App\Services\TodoService;
use Core\Response;
use ErrorException;
use Exception;
use ReflectionException;



class TodoController
{

  function __construct(public TodoService $todoService)
  {

  }



  public function show()
  {
    // throw new Exception('test');

    return (new Response())->json([
      'data' => [
        'learn rust',
        'learn laravel rust ',
      ]
    ])->send();
  }
}

