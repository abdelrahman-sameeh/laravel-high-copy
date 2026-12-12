<?php

namespace Core\Pipeline;

use Core\Container;
use Core\Contracts\ResponseInterface;
use Core\Request;
use Core\Contracts\PipelineInterface;




class Pipeline implements PipelineInterface
{

  private Request $request;
  private array $middlewares = [];

  public function __construct(private Container $container)
  {

  }

  public function send(Request $request): static
  {
    $this->request = $request;
    return $this;
  }

  public function through(array $middlewares): static
  {
    $this->middlewares = $middlewares;
    return $this;
  }



  public function then(callable $destination): ResponseInterface
  {
    $pipeline = array_reduce(
      array_reverse($this->middlewares),

      function ($next, $middleware) {

        return function ($request) use ($next, $middleware) {

          $middlewareInstance = $this->container->make($middleware);

          return $middlewareInstance->handle(
            $request,
            $next
          );
        };
      },

      $destination
    );

    return $pipeline($this->request);
  }



}

