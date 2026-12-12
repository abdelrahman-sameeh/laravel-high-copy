<?php

namespace Core\Contracts;

use Core\Request;

interface MiddlewareInterface{
  public function handle(Request $request, callable $next): ResponseInterface;

}

