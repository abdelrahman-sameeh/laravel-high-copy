<?php

namespace Core\Contracts;

use Core\Request;

interface PipelineInterface
{
  public function send(Request $request): static;

  public function through(array $middlewares): static;

  public function then(callable $destination): ResponseInterface;
}

