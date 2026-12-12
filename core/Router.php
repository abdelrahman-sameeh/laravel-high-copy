<?php
namespace Core;

use Core\Contracts\ResponseInterface;
use Core\Exceptions\HttpException;
use Core\Pipeline\Pipeline;

class Router
{
  private array $routes = [];
  private array $dynamicRoutes = [];
  private array $middlewares = [];


  public function __construct(private Container $container, private Pipeline $pipeline)
  {
  }


  public function get($path, array|callable $handler)
  {
    $this->addRoute('GET', $path, $handler);
  }
  public function post($path, array|callable $handler)
  {
    $this->addRoute('POST', $path, $handler);
  }
  public function put($path, array|callable $handler)
  {
    $this->addRoute('PUT', $path, $handler);
  }

  public function patch($path, array|callable $handler)
  {
    $this->addRoute('PATCH', $path, $handler);
  }
  public function delete($path, array|callable $handler)
  {
    $this->addRoute('DELETE', $path, $handler);
  }

  public function dispatch(Request $request)
  {
    $method = $request->method();
    $path = $request->path();

    $route = $this->matchRoute($path);

    if ($route === null) {
      return $this->notFound();
    }

    $routeData = $route['methods'][$method] ?? null;

    if ($routeData === null) {
      return $this->notAllowed($route['methods']);
    }

    $handler = $routeData['handler'];
    $middlewares = $routeData['middlewares'];

    return $this->pipeline
      ->send($request)
      ->through($middlewares)
      ->then(
        fn($request) =>
          $this->executeHandler($handler, $request, $route['params'])
      );
  }

  public function middlewares(...$middlewares)
  {
    $this->middlewares = $middlewares;
    return $this;
  }

  private function isDynamicRoutes($path)
  {
    return preg_match('/\{[^}]+\}/', $path) === 1;
  }

  private function convertPathToRegex($path)
  {
    return "#^" . preg_replace('/\{[^}]+\}/', '([^/]+)', $path) . "$#";
  }

  private function addRoute(
    string $method,
    string $path,
    array|callable $handler
  ) {
    $route = [
      'handler' => $handler,
      'middlewares' => $this->middlewares,
    ];

    if ($this->isDynamicRoutes($path)) {
      $pattern = $this->convertPathToRegex($path);

      $this->dynamicRoutes[$pattern][$method] = $route;
    } else {
      $this->routes[$path][$method] = $route;
    }

    $this->middlewares = [];
  }


  private function matchRoute(string $path)
  {
    if (isset($this->routes[$path])) {
      return [
        'methods' => $this->routes[$path],
        'params' => []
      ];
    }

    foreach ($this->dynamicRoutes as $pattern => $methods) {
      if (preg_match($pattern, $path, $matches)) {
        return [
          'methods' => $methods,
          'params' => array_slice($matches, 1)
        ];
      }
    }

    return null;
  }

  private function executeHandler(array|callable $handler, Request $request, array $params): ResponseInterface
  {
    if (is_callable($handler)) {
      $result = $handler(...$params);
    } else {

      if (
        !isset($handler[0], $handler[1]) ||
        count($handler) !== 2 ||
        !is_string($handler[0]) ||
        !is_string($handler[1])
      ) {
        throw new HttpException('Invalid route handler');
      }

      [$class, $action] = $handler;

      if (!class_exists($class)) {
        throw new HttpException(
          "Controller [$class] not found"
        );
      }

      $controller = $this->container->make($class);

      if (!is_callable([$controller, $action])) {
        throw new HttpException(
          "Action [$class::$action] is not callable"
        );
      }

      $result = $controller->$action($request, ...$params);
    }

    if (!$result instanceof ResponseInterface) {
      throw new HttpException(
        'Route handler must return ResponseInterface'
      );
    }

    return $result;
  }

  private function notFound()
  {
    return (new Response())->status(404)->json([
      'message' => 'Route Not Found'
    ])->send();
  }

  private function notAllowed($methods)
  {
    return (new Response())->status(405)->header('Allow', implode(', ', array_keys($methods)))->json([
      'message' => 'Method Not Allowed',
    ])->send();
  }

}

