<?php


namespace Core\Contracts;

interface ResponseInterface
{
    public function status(int $code): self;

    public function header(string $key, string $value): self;

    public function json(array $data): self;

    public function send(): void;
}