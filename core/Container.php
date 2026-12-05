<?php

namespace Core;


class Container
{

  public function __construct(private array $bindings)
  {
  }


  public function make(string $class)
  {
    $class = $this->bindings[$class] ?? $class;
    $reflection = new \ReflectionClass($class);

    if (!$reflection->isInstantiable()) {
      throw new \LogicException(
        "Class [$class] is not instantiable"
      );
    }

    $constructor = $reflection->getConstructor();
    if ($constructor == null) {
      return $reflection->newInstance();
    }

    $dependencies = [];
    $parameters = $constructor->getParameters();

    foreach ($parameters as $parameter) {
      $dependencies[] = $this->make($parameter->getType()->getName());
    }

    return $reflection->newInstanceArgs($dependencies);
  }


}

