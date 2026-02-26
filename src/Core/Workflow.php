<?php

namespace Samik\AIWorkflow\Core;

use Samik\AIWorkflow\Support\ExecutionTrace;
use Samik\AIWorkflow\Contracts\StepContract;
use Samik\AIWorkflow\Contracts\WorkflowContract;

class Workflow implements WorkflowContract
{
    protected array $steps = [];

    protected Context $context;

    public static function make(): static
    {
        return new static();
    }

    public function step(string $stepClass): static
    {
        if (! is_subclass_of($stepClass, StepContract::class)) {
            throw new \InvalidArgumentException(
                "{$stepClass} must implement StepContract"
            );
        }

        $this->steps[] = $stepClass;

        return $this;
    }

    public function context(array $data): static
    {
        $this->context = new Context($data);

        return $this;
    }

    public function run(array $input): Result
    {
        $runner = new StepRunner();
        $trace = new ExecutionTrace();

        $context = $this->context ?? new Context();

        $current = $input;

        foreach ($this->steps as $step) {
            $current = $runner->run($step, $current, $context, $trace);
        }

        return new Result(
            output: $current,
            trace: $trace->all(),
            tokens: 0,
        );
    }
}