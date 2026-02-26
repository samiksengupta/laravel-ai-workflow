<?php

namespace Samik\AIWorkflow\Core;

class Context
{
    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->data;
    }

    public function with(string $key, mixed $value): static
    {
        $clone = clone $this;
        $clone->data[$key] = $value;

        return $clone;
    }
}