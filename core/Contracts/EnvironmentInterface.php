<?php

namespace Core\Contracts;

interface EnvironmentInterface
{
    /**
     * Get an environment variable.
     */
    public function get(string $key, mixed $default = null): mixed;

    /**
     * Check if an environment variable exists.
     */
    public function has(string $key): bool;
    /**
     * Load environment variables from a file.
     */
    public function load(string $path): void;
}

