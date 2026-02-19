<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Validation;

interface ValueGuard
{
    public function assert(mixed $value): void;

    /** For error messages / docs. */
    public function describe(): string;
}
