<?php

namespace Core;

use Core\Contracts\ResponseInterface;

class Response implements ResponseInterface
{
  private int $statusCode = 200;
  private array $headers = ["content-type" => "application/json"];
  private string $body = '';


  public function status(int $statusCode): self
  {
    $this->statusCode = $statusCode;
    return $this;
  }

  public function header(string $key, string $value): self
  {
    $this->headers[strtolower($key)] = $value;
    return $this;
  }

  public function json(array $data): self
  {
    $this->body = json_encode($data, JSON_THROW_ON_ERROR);
    return $this;
  }

  public function send(): void
  {
    http_response_code($this->statusCode);
    foreach ($this->headers as $key => $value) {
      header($key . ": " . $value);
    }
    echo $this->body;
  }

}

