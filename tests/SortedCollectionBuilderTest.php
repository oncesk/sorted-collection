<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Tests;

use Oncesk\SortedCollection\Builder\SortedCollectionBuilder;
use Oncesk\SortedCollection\Support\OnDuplicate;
use Oncesk\SortedCollection\Support\SortOrder;
use Oncesk\SortedCollection\Validation\ScalarTypeGuard;
use PHPUnit\Framework\TestCase;

final class SortedCollectionBuilderTest extends TestCase
{
    public function testBuilderIntsDefaultOrder(): void
    {
        $collection = SortedCollectionBuilder::ints()->build();
        $collection->add(2);
        $collection->add(1);
        $collection->add(3);

        self::assertSame([1, 2, 3], $collection->toArray());
    }

    public function testBuilderDescOrder(): void
    {
        $collection = SortedCollectionBuilder::ints(SortOrder::Desc)->build();
        $collection->add(2);
        $collection->add(1);
        $collection->add(3);

        self::assertSame([3, 2, 1], $collection->toArray());
    }

    public function testBuilderUniqueAndGuardComposition(): void
    {
        $collection = SortedCollectionBuilder::ints()
            ->guard(new ScalarTypeGuard('int'))
            ->unique(OnDuplicate::Throw)
            ->build();

        $collection->add(1);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('int');
        $collection->add('not-int');
    }
}
