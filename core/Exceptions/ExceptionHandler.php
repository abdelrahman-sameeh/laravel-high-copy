<?php


namespace Core\Exceptions;


use Core\Exceptions\HttpException;
use Core\Response;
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
      error_log((string) $e);
    }

    $data = [
      "status" => 'failed',
      "message" => $message,
      "traceString" => $e->getTraceAsString(),
      "file" => $e->getFile(),
      "line" => $e->getLine(),
      "trace" => $e->getTrace(),
    ];

    (new Response())->status($statusCode)->json($data)->send();
  }

}

