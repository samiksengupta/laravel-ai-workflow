<?php

namespace Samik\AIWorkflow\Contracts;

use Samik\AIWorkflow\Core\Context;

interface StepContract
{
    public function handle(array $input, Context $context): array;

    public function input(): array;

    public function output(): array;
}