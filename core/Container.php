<?php

namespace Core;

use ReflectionNamedType;


class Container
{

  public function __construct(private array $bindings)
  {
  }


  public function make(string $class)
  {
    $class = $this->bindings[$class] ?? $class;

    if (!class_exists($class)) {
      throw new \LogicException(
        "Class [$class] does not exist"
      );
    }

    $reflection = new \ReflectionClass($class);

    if (!$reflection->isInstantiable()) {
      throw new \LogicException(
        "Class [$class] is not instantiable"
      );
    }

    $constructor = $reflection->getConstructor();

    if ($constructor === null) {
      return $reflection->newInstance();
    }

    $dependencies = [];

    foreach ($constructor->getParameters() as $parameter) {

      $type = $parameter->getType();

      // Class Dependency
      if (
        $type instanceof \ReflectionNamedType &&
        !$type->isBuiltin()
      ) {
        $dependencies[] = $this->make($type->getName());
        continue;
      }

      // Primitive Value
      $name = $parameter->getName();

      if (array_key_exists($name, $this->bindings)) {
        $dependencies[] = $this->bindings[$name];
        continue;
      }

      // Default Value
      if ($parameter->isDefaultValueAvailable()) {
        $dependencies[] = $parameter->getDefaultValue();
        continue;
      }

      throw new \LogicException(
        "Unable to resolve parameter [$name] in class [$class]"
      );
    }

    return $reflection->newInstanceArgs($dependencies);
  }
}

