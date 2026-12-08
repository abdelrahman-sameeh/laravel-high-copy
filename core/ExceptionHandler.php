<?php


namespace Core;

use HttpException;
use Throwable;


class ExceptionHandler
{
  public function handle(Throwable $e)
  {
    $statusCode = 500;
    $message = "Internal Server Error";

    if ($e instanceof HttpException) {
      $statusCode = $e->getStatusCode();
      $message = $e->getMessage();
    }else{
      // log error
    }
    (new Response())->status($statusCode)->json([
      "status" => 'failed',
      "message" => $message,
    ])->send();
  }

}

