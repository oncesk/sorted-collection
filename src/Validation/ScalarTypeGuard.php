<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Validation;

final class ScalarTypeGuard implements ValueGuard
{
    private string $type;

    public function __construct(string $type)
    {
        $type = strtolower($type);
        $allowed = [
            'int',
            'integer',
            'string',
            'float',
            'double',
            'array',
            'object',
            'callable',
            'resource',
        ];

        if (!in_array($type, $allowed, true)) {
            throw new \InvalidArgumentException("Unsupported scalar type guard: {$type}");
        }

        $this->type = $type;
    }

    public function assert(mixed $value): void
    {
        $ok = match ($this->type) {
            'int', 'integer' => is_int($value),
            'string' => is_string($value),
            'float', 'double' => is_float($value),
            'array' => is_array($value),
            'object' => is_object($value),
            'callable' => is_callable($value),
            'resource' => is_resource($value),
            default => false,
        };

        if (!$ok) {
            $actual = get_debug_type($value);
            throw new \InvalidArgumentException("Expected {$this->describe()}, got {$actual}.");
        }
    }

    public function describe(): string
    {
        return $this->type;
    }
}
