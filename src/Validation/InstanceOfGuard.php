<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Validation;

final class InstanceOfGuard implements ValueGuard
{
    public function __construct(
        private string $fqcn,
    ) {
    }

    public function assert(mixed $value): void
    {
        if (!$value instanceof $this->fqcn) {
            $actual = get_debug_type($value);
            throw new \InvalidArgumentException("Expected {$this->describe()}, got {$actual}.");
        }
    }

    public function describe(): string
    {
        return "instanceof {$this->fqcn}";
    }
}
