<?php

namespace Samik\AIWorkflow\Core;

use LogicException;
use Samik\AIWorkflow\Contracts\StepContract;
use Samik\AIWorkflow\Support\SchemaValidator;

abstract class Step implements StepContract
{
    /**
     * Optional static agent binding.
     * Most steps will just set this.
     */
    protected ?string $agent = null;

    protected Context $context;

    abstract public function input(): array;

    abstract public function output(): array;

    /**
     * Override this method for dynamic agent resolution.
     */
    protected function agent(): string
    {
        if ($this->agent !== null) {
            return $this->agent;
        }

        throw new LogicException(
            sprintf(
                '%s must define a protected $agent property or override agent() method.',
                static::class
            )
        );
    }

    public function handle(array $input, Context $context): array
    {
        $this->context = $context;

        SchemaValidator::validate($this->input(), $input);

        $agent = $this->agent();

        $response = app($agent)->prompt($input);

        SchemaValidator::validate($this->output(), $response);

        return $response;
    }

    protected function context(): Context
    {
        return $this->context;
    }
}