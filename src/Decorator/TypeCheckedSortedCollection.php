<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Decorator;

use Oncesk\SortedCollection\Contract\SortedCollection;
use Oncesk\SortedCollection\Validation\ValueGuard;

final class TypeCheckedSortedCollection implements SortedCollection
{
    public function __construct(
        private SortedCollection $inner,
        private ValueGuard $guard,
    ) {
    }

    public function add(mixed $value): void
    {
        $this->guard->assert($value);
        $this->inner->add($value);
    }

    public function remove(mixed $value): bool
    {
        $this->guard->assert($value);

        return $this->inner->remove($value);
    }

    public function contains(mixed $value): bool
    {
        $this->guard->assert($value);

        return $this->inner->contains($value);
    }

    public function toArray(): array
    {
        return $this->inner->toArray();
    }

    public function count(): int
    {
        return $this->inner->count();
    }

    public function getIterator(): \Traversable
    {
        return $this->inner->getIterator();
    }
}
