<?php


namespace Core\Contracts;


interface RequestInterface
{

  public function method(): string;
  public function path(): string;
  public function query(?string $key = null, mixed $default = null): mixed;
  public function body(): array;
  public function headers(): array;
  public function header(string $key, mixed $default = null);

}
