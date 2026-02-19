<?php

declare(strict_types=1);

namespace Oncesk\SortedCollection\Tests;

use Oncesk\SortedCollection\Decorator\TypeCheckedSortedCollection;
use Oncesk\SortedCollection\Impl\SortedArrayList;
use Oncesk\SortedCollection\Validation\ScalarTypeGuard;
use PHPUnit\Framework\TestCase;

final class TypeCheckedSortedCollectionTest extends TestCase
{
    public function testGuardRejectsWrongTypeOnAddRemoveContains(): void
    {
        $inner = new SortedArrayList(static fn (int $a, int $b): int => $a <=> $b);
        $guard = new ScalarTypeGuard('int');
        $collection = new TypeCheckedSortedCollection($inner, $guard);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('int');
        $collection->add('not-int');
    }

    public function testGuardRejectsWrongTypeOnRemove(): void
    {
        $inner = new SortedArrayList(static fn (int $a, int $b): int => $a <=> $b);
        $guard = new ScalarTypeGuard('int');
        $collection = new TypeCheckedSortedCollection($inner, $guard);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('int');
        $collection->remove('not-int');
    }

    public function testGuardRejectsWrongTypeOnContains(): void
    {
        $inner = new SortedArrayList(static fn (int $a, int $b): int => $a <=> $b);
        $guard = new ScalarTypeGuard('int');
        $collection = new TypeCheckedSortedCollection($inner, $guard);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('int');
        $collection->contains('not-int');
    }
}
