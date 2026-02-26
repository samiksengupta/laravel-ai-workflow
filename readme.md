# Laravel AI Workflow

Build structured AI workflows in Laravel using the official AI SDK.

This package lets you chain AI agents into predictable, multi-step pipelines. It handles the orchestration for you, ensuring inputs and outputs are validated at every step.

It's designed for building reliable production features where structure matters, rather than experimental autonomous agents.

---

## Requirements

- PHP 8.4+
- Laravel 12+
- laravel/ai ^0.1

---

## Installation

```bash
composer require samiksengupta/laravel-ai-workflow
```

The service provider is auto-discovered.

---

## What This Package Offers

Laravel AI Workflow introduces:

- **Step abstraction** (atomic AI unit)
- **Workflow engine** (deterministic execution)
- **Schema validation between steps**
- **Execution tracing**
- **Context propagation**

---

# Core Concepts

## Step

A Step represents a single AI execution unit.

Each Step:

- Wraps a Laravel AI Agent
- Defines input schema
- Defines output schema
- Validates structure at runtime

### Example

```php
use Samik\AIWorkflow\Core\Step;

class ResearchStep extends Step
{
    protected ?string $agent = ResearchAgent::class;

    public function input(): array
    {
        return [
            'topic' => 'string',
        ];
    }

    public function output(): array
    {
        return [
            'facts' => 'array',
        ];
    }
}
```

---

## Workflow

A Workflow executes Steps sequentially and passes validated output forward.

```php
use Samik\AIWorkflow\Core\Workflow;

$result = Workflow::make()
    ->step(ResearchStep::class)
    ->run([
        'topic' => 'AI adoption in SaaS',
    ]);

return $result->output();
```

Execution flow:

1. Input validated against Step schema
2. Agent executed
3. Output validated
4. Passed to next Step
5. Result returned

---

## Multi-Step Pipeline

```php
$result = Workflow::make()
    ->step(PlanStep::class)
    ->step(ResearchStep::class)
    ->step(SummaryStep::class)
    ->run([
        'topic' => 'AI in healthcare',
    ]);
```

Data flows deterministically:

```
Input → Plan → Research → Summary → Output
```

---

## Context

Workflows may carry shared contextual data across steps.

```php
$result = Workflow::make()
    ->context([
        'user_id' => auth()->id(),
        'tier' => 'pro',
    ])
    ->step(ResearchStep::class)
    ->run(['topic' => 'AI systems']);
```

Inside a Step:

```php
$this->context()->get('tier');
```

Context is isolated from prompt data and remains structured.

---

## Dynamic Agent Resolution

Steps may dynamically determine which agent to use by overriding the `agent()` method.

```php
class SmartSummaryStep extends Step
{
    protected function agent(): string
    {
        return $this->context()->get('tier') === 'pro'
            ? AdvancedSummaryAgent::class
            : BasicSummaryAgent::class;
    }

    public function input(): array
    {
        return ['content' => 'string'];
    }

    public function output(): array
    {
        return ['summary' => 'string'];
    }
}
```

---

## Schema Validation

Each Step enforces its declared schema:

- Missing keys throw exceptions
- Type mismatches throw exceptions
- Invalid output fails immediately

Supported primitive types (v0.1):

- `string`
- `int`
- `float`
- `bool`
- `array`

---

## Result Object

Workflows return a `Result` object.

```php
$result->output();
$result->trace();
$result->tokens();
```

### Execution Trace Example

```php
[
    [
        'step' => ResearchStep::class,
        'input' => [...],
        'output' => [...],
        'tokens' => 0,
        'timestamp' => '2026-02-26T10:15:32Z',
    ],
]
```

Trace enables debugging and observability.

---

# Architecture Overview

```
Workflow
   ↓
StepRunner
   ↓
Step
   ↓
Laravel AI Agent
```

Supporting components:

- Context
- SchemaValidator
- ExecutionTrace
- Result
- Contracts

Each component has a single responsibility.

---

# Testing

Run tests:

```bash
composer test
```

The package includes architecture-level tests validating:

- Step execution
- Schema enforcement
- Multi-step chaining
- Trace recording
- Context propagation

---

# Versioning

This package follows Semantic Versioning.

Current version is `0.x`, meaning:

- API may evolve
- Breaking changes may occur before 1.0
- Stability increases as real-world usage grows

---

# Roadmap

v0.x:

- Stabilize Step and Workflow API
- Improve validation robustness
- Strengthen test coverage

v1.0 goals:

- Locked public API
- Extended schema validation
- Improved trace metadata
- Optional branching support

---

# Contributing

Contributions are welcome.

Please:

- Keep abstractions minimal
- Avoid premature feature expansion
- Maintain deterministic execution philosophy

---

# License

MIT