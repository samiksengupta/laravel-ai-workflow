<?php

namespace Samik\AIWorkflow\Core;

class Result
{
    public function __construct(
        protected array $output,
        protected array $trace,
        protected int $tokens = 0,
    ) {}

    public function output(): array
    {
        return $this->output;
    }

    public function trace(): array
    {
        return $this->trace;
    }

    public function tokens(): int
    {
        return $this->tokens;
    }
}