<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Contract;

use IteratorAggregate;

interface SortedCollection extends \Countable, IteratorAggregate
{
    public function add(mixed $value): void;

    /** Removes ONE occurrence. */
    public function remove(mixed $value): bool;

    public function contains(mixed $value): bool;

    public function toArray(): array;
}
