<?php

namespace App\Controllers;

use App\Services\TodoService;
use Core\Response;



class TodoController
{

  function __construct(public TodoService $todoService)
  {

  }



  public function show()
  {

    return (new Response())->json([
      'data' => [
        'learn rust',
        'learn laravel rust ',
      ]
    ])->send();
  }
}

