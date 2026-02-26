<?php

namespace Samik\AIWorkflow\Contracts;

use Samik\AIWorkflow\Core\Result;

interface WorkflowContract
{
    public static function make(): static;

    public function step(string $stepClass): static;

    public function context(array $data): static;

    public function run(array $input): Result;
}