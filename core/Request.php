<?php
namespace Core;

use Core\Contracts\RequestInterface;

class Request implements RequestInterface
{
  public function method(): string
  {
    return $_SERVER['REQUEST_METHOD'];
  }

  public function path(): string
  {
    return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  }

  public function query(?string $key = null, mixed $default = null): mixed
  {
    if ($key === null) {
      return $_GET;
    }

    return $_GET[$key] ?? $default;
  }

  public function body(): array
  {
    $rawBody = file_get_contents('php://input');
    if ($rawBody == '') {
      return [];
    }

    $data = json_decode(
      $rawBody,
      true,
      512,
      JSON_THROW_ON_ERROR
    );

    if (!is_array($data)) {
      throw new \InvalidArgumentException('Invalid request body');
    }

    return $data;
  }

  public function headers(): array
  {
    $headers = getallheaders() ?: [];
    return array_change_key_case($headers);
  }

  public function header(string $key, mixed $default = null)
  {
    return $this->headers()[strtolower($key)] ?? $default;
  }

}
