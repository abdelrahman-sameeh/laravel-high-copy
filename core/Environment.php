<?php

namespace Core;

use Core\Contracts\EnvironmentInterface;
use RuntimeException;

class Environment implements EnvironmentInterface
{
  private array $data = [];

  public function get(string $key, mixed $default = null): mixed
  {
    return array_key_exists($key, $this->data)
      ? $this->data[$key]
      : $default;
  }

  public function has(string $key): bool
  {
    return array_key_exists($key, $this->data);
  }

  public function load(string $filename): void
  {
    $filePath = __DIR__ . "/../env/{$filename}";

    if (!is_file($filePath) || !is_readable($filePath)) {
      throw new RuntimeException(
        "Environment file [$filename] does not exist or is not readable."
      );
    }

    $content = file_get_contents($filePath);

    if ($content === false) {
      throw new RuntimeException(
        "Unable to read environment file [$filename]."
      );
    }

    $parsedData = $this->parse($content);

    $this->data = array_merge($this->data, $parsedData);
  }


  private function parse(string $content): array
  {
    $data = [];

    $lines = preg_split('/\r\n|\r|\n/', $content);

    foreach ($lines as $line) {
      $line = trim($line);

      // Ignore empty lines and comments
      if ($line === '' || str_starts_with($line, '#')) {
        continue;
      }

      // Split key and value
      $parts = explode('=', $line, 2);

      if (count($parts) !== 2) {
        continue;
      }

      [$key, $value] = $parts;

      $key = trim($key);
      $value = trim($value);

      if ($key === '') {
        continue;
      }

      // Remove surrounding quotes
      if (
        (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
        (str_starts_with($value, "'") && str_ends_with($value, "'"))
      ) {
        $value = substr($value, 1, -1);
      }

      $data[$key] = $this->castValue($value);
    }

    return $data;
  }

  private function castValue(string $value): mixed
  {
    return match (strtolower($value)) {
      'true' => true,
      'false' => false,
      'null' => null,
      default => $this->castNumber($value),
    };
  }

  private function castNumber(string $value): mixed
  {
    if (is_numeric($value)) {
      if (str_contains($value, '.') || stripos($value, 'e') !== false) {
        return (float) $value;
      }

      return (int) $value;
    }

    return $value;
  }


}
