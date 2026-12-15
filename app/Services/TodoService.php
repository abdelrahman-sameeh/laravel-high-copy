<?php

namespace App\Services;

use App\Contracts\Payment;


class Database
{
  public function __construct(private string $host, private string $database)
  {
  }

  public function connect(){
    return "connect to {$this->database} database ";
  }

}

class TodoService
{

  public function __construct(public Database $database)
  {
  }

  public function getTodos(){
    return $this->database->connect();
  }

}

