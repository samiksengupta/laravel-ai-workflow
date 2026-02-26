<?php

namespace Samik\AIWorkflow\Support;

use InvalidArgumentException;

class SchemaValidator
{
    public static function validate(array $schema, array $data): void
    {
        foreach ($schema as $key => $type) {

            if (! array_key_exists($key, $data)) {
                throw new InvalidArgumentException("Missing required key: {$key}");
            }

            if (! self::matchesType($data[$key], $type)) {
                throw new InvalidArgumentException("Invalid type for key: {$key}");
            }
        }
    }

    protected static function matchesType(mixed $value, string $type): bool
    {
        return match ($type) {
            'string' => is_string($value),
            'int' => is_int($value),
            'float' => is_float($value),
            'bool' => is_bool($value),
            'array' => is_array($value),
            default => true,
        };
    }
}