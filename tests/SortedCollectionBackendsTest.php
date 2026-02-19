<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Tests;

use Oncesk\SortedCollection\Impl\SortedArrayList;
use Oncesk\SortedCollection\Impl\SortedLinkedList;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SortedCollectionBackendsTest extends TestCase
{
    /**
     * @return array<string, array{0: class-string}>
     */
    public static function backendClasses(): array
    {
        return [
            'array' => [SortedArrayList::class],
            'linked' => [SortedLinkedList::class],
        ];
    }

    #[DataProvider('backendClasses')]
    public function testKeepsSortedOrderIntsAsc(string $class): void
    {
        $collection = new $class(static fn (int $a, int $b): int => $a <=> $b);
        $collection->add(3);
        $collection->add(1);
        $collection->add(5);
        $collection->add(2);

        self::assertSame([1, 2, 3, 5], $collection->toArray());
    }

    #[DataProvider('backendClasses')]
    public function testKeepsSortedOrderIntsDesc(string $class): void
    {
        $collection = new $class(static fn (int $a, int $b): int => $b <=> $a);
        $collection->add(3);
        $collection->add(1);
        $collection->add(2);

        self::assertSame([3, 2, 1], $collection->toArray());
    }

    #[DataProvider('backendClasses')]
    public function testDuplicatesAreAllowedByDefault(string $class): void
    {
        $collection = new $class(static fn (int $a, int $b): int => $a <=> $b);
        $collection->add(2);
        $collection->add(2);

        self::assertSame(2, $collection->count());
        self::assertSame([2, 2], $collection->toArray());
    }

    #[DataProvider('backendClasses')]
    public function testRemoveRemovesOneOccurrence(string $class): void
    {
        $collection = new $class(static fn (int $a, int $b): int => $a <=> $b);
        $collection->add(1);
        $collection->add(1);
        $collection->add(1);

        self::assertTrue($collection->remove(1));
        self::assertSame(2, $collection->count());
        self::assertTrue($collection->contains(1));
    }

    #[DataProvider('backendClasses')]
    public function testContainsUsesComparatorEquality(string $class): void
    {
        $collection = new $class(static fn (string $a, string $b): int => strcasecmp($a, $b));
        $collection->add('a');

        self::assertTrue($collection->contains('A'));
    }
}
