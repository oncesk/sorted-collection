<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Decorator;

use Oncesk\SortedCollection\Contract\SortedCollection;
use Oncesk\SortedCollection\Support\OnDuplicate;

final class UniqueSortedCollection implements SortedCollection
{
    public function __construct(
        private SortedCollection $inner,
        private OnDuplicate $mode = OnDuplicate::Ignore,
    ) {
    }

    public function add(mixed $value): void
    {
        if ($this->inner->contains($value)) {
            if (OnDuplicate::Throw === $this->mode) {
                throw new \InvalidArgumentException('Duplicate value is not allowed.');
            }

            return;
        }

        $this->inner->add($value);
    }

    public function remove(mixed $value): bool
    {
        return $this->inner->remove($value);
    }

    public function contains(mixed $value): bool
    {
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
