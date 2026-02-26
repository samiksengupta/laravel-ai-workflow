<?php

use Tests\TestCase;
use Samik\AIWorkflow\Core\Workflow;

// Uses the global TestCase via tests/Pest.php

class FakeAgent
{
    public function prompt(array $input): array
    {
        return ['result' => 'processed'];
    }
}

class ValidStep extends \Samik\AIWorkflow\Core\Step
{
    protected ?string $agent = FakeAgent::class;

    public function input(): array
    {
        return ['value' => 'string'];
    }

    public function output(): array
    {
        return ['result' => 'string'];
    }
}

it('runs a single step workflow successfully', function () {

    app()->bind(FakeAgent::class, fn() => new FakeAgent());

    $result = Workflow::make()
        ->step(ValidStep::class)
        ->run(['value' => 'hello']);

    expect($result->output())
        ->toBe(['result' => 'processed']);
});