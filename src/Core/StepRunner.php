<?php

namespace Samik\AIWorkflow\Core;

use Samik\AIWorkflow\Support\ExecutionTrace;

class StepRunner
{
    public function run(
        string $stepClass,
        array $input,
        Context $context,
        ExecutionTrace $trace
    ): array {

        $step = app($stepClass);

        $output = $step->handle($input, $context);

        $trace->add($stepClass, $input, $output);

        return $output;
    }
}