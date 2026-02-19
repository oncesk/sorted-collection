<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Impl;

use Oncesk\SortedCollection\Contract\SortedCollection;

final class SortedArrayList implements SortedCollection
{
    /** @var array<int, mixed> */
    private array $items = [];

    public function __construct(
        /** @var callable */
        private $compare,
    ) {
    }

    public function add(mixed $value): void
    {
        $index = $this->lowerBound($value);
        array_splice($this->items, $index, 0, [$value]);
    }

    public function remove(mixed $value): bool
    {
        $index = $this->lowerBound($value);
        if ($index < count($this->items) && 0 === $this->cmp($this->items[$index], $value)) {
            array_splice($this->items, $index, 1);

            return true;
        }

        return false;
    }

    public function contains(mixed $value): bool
    {
        $index = $this->lowerBound($value);

        return $index < count($this->items) && 0 === $this->cmp($this->items[$index], $value);
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->items);
    }

    private function lowerBound(mixed $value): int
    {
        $low = 0;
        $high = count($this->items);

        while ($low < $high) {
            $mid = intdiv($low + $high, 2);
            if ($this->cmp($this->items[$mid], $value) < 0) {
                $low = $mid + 1;
            } else {
                $high = $mid;
            }
        }

        return $low;
    }

    private function cmp(mixed $a, mixed $b): int
    {
        return ($this->compare)($a, $b);
    }
}
