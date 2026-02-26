<?php

namespace Samik\AIWorkflow\Support;

class ExecutionTrace
{
    protected array $steps = [];

    public function add(string $step, array $input, array $output, int $tokens = 0): void
    {
        $this->steps[] = [
            'step' => $step,
            'input' => $input,
            'output' => $output,
            'tokens' => $tokens,
            'timestamp' => now()->toISOString(),
        ];
    }

    public function all(): array
    {
        return $this->steps;
    }
}