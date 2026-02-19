<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Impl;

use Oncesk\SortedCollection\Contract\SortedCollection;

final class SortedLinkedList implements SortedCollection
{
    private ?Node $head = null;
    private int $count = 0;

    public function __construct(
        /** @var callable */
        private $compare,
    ) {
    }

    public function add(mixed $value): void
    {
        $newNode = new Node($value);

        if (null === $this->head) {
            $this->head = $newNode;
            ++$this->count;

            return;
        }

        if ($this->cmp($this->head->value, $value) >= 0) {
            $newNode->next = $this->head;
            $this->head = $newNode;
            ++$this->count;

            return;
        }

        $prev = $this->head;
        $current = $this->head->next;
        while (null !== $current && $this->cmp($current->value, $value) < 0) {
            $prev = $current;
            $current = $current->next;
        }

        $newNode->next = $current;
        $prev->next = $newNode;
        ++$this->count;
    }

    public function remove(mixed $value): bool
    {
        if (null === $this->head) {
            return false;
        }

        $cmpHead = $this->cmp($this->head->value, $value);
        if (0 === $cmpHead) {
            $this->head = $this->head->next;
            --$this->count;

            return true;
        }
        if ($cmpHead > 0) {
            return false;
        }

        $prev = $this->head;
        $current = $this->head->next;
        while (null !== $current) {
            $cmp = $this->cmp($current->value, $value);
            if (0 === $cmp) {
                $prev->next = $current->next;
                --$this->count;

                return true;
            }
            if ($cmp > 0) {
                return false;
            }
            $prev = $current;
            $current = $current->next;
        }

        return false;
    }

    public function contains(mixed $value): bool
    {
        $current = $this->head;
        while (null !== $current) {
            $cmp = $this->cmp($current->value, $value);
            if (0 === $cmp) {
                return true;
            }
            if ($cmp > 0) {
                return false;
            }
            $current = $current->next;
        }

        return false;
    }

    public function toArray(): array
    {
        $result = [];
        $current = $this->head;
        while (null !== $current) {
            $result[] = $current->value;
            $current = $current->next;
        }

        return $result;
    }

    public function count(): int
    {
        return $this->count;
    }

    public function getIterator(): \Traversable
    {
        $current = $this->head;
        while (null !== $current) {
            yield $current->value;
            $current = $current->next;
        }
    }

    private function cmp(mixed $a, mixed $b): int
    {
        return ($this->compare)($a, $b);
    }
}

/**
 * @internal
 */
final class Node
{
    public mixed $value;
    public ?Node $next = null;

    public function __construct(mixed $value)
    {
        $this->value = $value;
    }
}
