<?php

namespace App\Controllers;

use App\Services\TodoService;
use Core\Request;
use Core\Response;



class TodoController
{

  function __construct(public TodoService $todoService)
  {

  }


  public function show(Request $request)
  {

    var_dump($request->email);

    return (new Response())->json([
      'data' => [
        'learn rust',
        'learn laravel rust ',
      ]
    ]);
  }
}

