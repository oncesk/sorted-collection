<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Builder;

use Oncesk\SortedCollection\Contract\SortedCollection;
use Oncesk\SortedCollection\Decorator\TypeCheckedSortedCollection;
use Oncesk\SortedCollection\Decorator\UniqueSortedCollection;
use Oncesk\SortedCollection\Impl\SortedArrayList;
use Oncesk\SortedCollection\Impl\SortedLinkedList;
use Oncesk\SortedCollection\Support\OnDuplicate;
use Oncesk\SortedCollection\Support\SortOrder;
use Oncesk\SortedCollection\Validation\ValueGuard;

final class SortedCollectionBuilder
{
    private const BACKEND_LINKED = 'linked';
    private const BACKEND_ARRAY = 'array';

    /** @var callable */
    private $compare;

    private SortOrder $order;
    private string $backend = self::BACKEND_LINKED;
    private ?ValueGuard $guard = null;
    private ?OnDuplicate $uniqueMode = null;

    private function __construct(callable $compare, SortOrder $order)
    {
        $this->compare = $compare;
        $this->order = $order;
    }

    public static function ints(SortOrder $order = SortOrder::Asc): self
    {
        return new self(static fn (int $a, int $b): int => $a <=> $b, $order);
    }

    public static function strings(SortOrder $order = SortOrder::Asc): self
    {
        return new self(static fn (string $a, string $b): int => strcmp($a, $b), $order);
    }

    public static function custom(callable $compare, SortOrder $order = SortOrder::Asc): self
    {
        return new self($compare, $order);
    }

    public function linkedList(): self
    {
        $this->backend = self::BACKEND_LINKED;

        return $this;
    }

    public function arrayBacked(): self
    {
        $this->backend = self::BACKEND_ARRAY;

        return $this;
    }

    public function guard(ValueGuard $guard): self
    {
        $this->guard = $guard;

        return $this;
    }

    public function unique(OnDuplicate $mode = OnDuplicate::Ignore): self
    {
        $this->uniqueMode = $mode;

        return $this;
    }

    public function build(): SortedCollection
    {
        $compare = $this->compare;
        if (SortOrder::Desc === $this->order) {
            $compare = static fn (mixed $a, mixed $b): int => ($compare)($b, $a);
        }

        $collection = self::BACKEND_ARRAY === $this->backend
            ? new SortedArrayList($compare)
            : new SortedLinkedList($compare);

        if (null !== $this->guard) {
            $collection = new TypeCheckedSortedCollection($collection, $this->guard);
        }

        if (null !== $this->uniqueMode) {
            $collection = new UniqueSortedCollection($collection, $this->uniqueMode);
        }

        return $collection;
    }
}
