<?php

namespace App\Middlewares;

use Core\Contracts\MiddlewareInterface;
use Core\Contracts\ResponseInterface;
use Core\Request;


class LoggingMiddleware implements MiddlewareInterface{

  public function handle(Request $request, callable $next): ResponseInterface{

        error_log('Request: ' . $request->method());

        $response = $next($request);

        error_log('Response handled');

        return $response;

  }

}
