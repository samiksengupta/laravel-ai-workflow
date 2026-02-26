<?php

namespace Tests;

use Samik\AIWorkflow\AIWorkflowServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            AIWorkflowServiceProvider::class,
        ];
    }
}