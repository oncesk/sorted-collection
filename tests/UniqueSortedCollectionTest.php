<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Tests;

use Oncesk\SortedCollection\Decorator\UniqueSortedCollection;
use Oncesk\SortedCollection\Impl\SortedArrayList;
use Oncesk\SortedCollection\Support\OnDuplicate;
use PHPUnit\Framework\TestCase;

final class UniqueSortedCollectionTest extends TestCase
{
    public function testUniqueIgnoreDoesNotIncreaseCount(): void
    {
        $inner = new SortedArrayList(static fn (int $a, int $b): int => $a <=> $b);
        $collection = new UniqueSortedCollection($inner, OnDuplicate::Ignore);

        $collection->add(1);
        $collection->add(1);

        self::assertSame(1, $collection->count());
        self::assertSame([1], $collection->toArray());
    }

    public function testUniqueThrowThrowsException(): void
    {
        $inner = new SortedArrayList(static fn (int $a, int $b): int => $a <=> $b);
        $collection = new UniqueSortedCollection($inner, OnDuplicate::Throw);

        $collection->add(1);

        $this->expectException(\InvalidArgumentException::class);
        $collection->add(1);
    }
}
