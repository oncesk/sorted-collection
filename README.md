# SortedCollection

A production-oriented implementation of a **sorted collection library
for PHP 8.3+**, featuring:

-   Always-sorted collections
-   Configurable ordering (ASC / DESC)
-   Comparator-based equality
-   Optional type validation
-   Optional uniqueness (set semantics)
-   Multiple storage backends (LinkedList, Array)

This library was designed to satisfy the requirement of implementing a
**SortedLinkedList**, while providing a clean and extensible
architecture.

------------------------------------------------------------------------

# Installation

``` bash
composer require oncesk/sorted-collection
```

PHP 8.2 or higher is required.

------------------------------------------------------------------------

# Quick Start

## Integers (Ascending, Linked List backend)

``` php
use Oncesk\SortedCollection\Builder\SortedCollectionBuilder;

$collection = SortedCollectionBuilder::ints()
    ->linkedList()
    ->build();

$collection->add(5);
$collection->add(1);
$collection->add(3);

print_r($collection->toArray());
// [1, 3, 5]
```

------------------------------------------------------------------------

## Strings (Descending, Array backend)

``` php
use Oncesk\SortedCollection\Builder\SortedCollectionBuilder;
use Oncesk\SortedCollection\Support\SortOrder;

$collection = SortedCollectionBuilder::strings(SortOrder::Desc)
    ->arrayBacked()
    ->build();

$collection->add("b");
$collection->add("a");
$collection->add("c");

print_r($collection->toArray());
// ["c", "b", "a"]
```

------------------------------------------------------------------------

# Unique Mode (Set Semantics)

By default, duplicates are allowed.

## Throw on duplicate

``` php
use Oncesk\SortedCollection\Support\OnDuplicate;

$collection = SortedCollectionBuilder::ints()
    ->unique(OnDuplicate::Throw)
    ->build();

$collection->add(1);
$collection->add(1); // throws InvalidArgumentException
```

## Ignore duplicates

``` php
$collection = SortedCollectionBuilder::ints()
    ->unique(OnDuplicate::Ignore)
    ->build();

$collection->add(1);
$collection->add(1); // silently ignored
```

Uniqueness is determined by:

    compare($a, $b) === 0

------------------------------------------------------------------------

# Custom Comparator

You may define your own ordering logic.

``` php
use Oncesk\SortedCollection\Builder\SortedCollectionBuilder;

$collection = SortedCollectionBuilder::custom(
    fn(DateTimeInterface $a, DateTimeInterface $b) =>
        $a->getTimestamp() <=> $b->getTimestamp()
)->build();
```

------------------------------------------------------------------------

# Type Validation

Type checking is optional and implemented via guards.

``` php
use Oncesk\SortedCollection\Validation\InstanceOfGuard;

$collection = SortedCollectionBuilder::custom(
    fn($a, $b) => $a <=> $b
)->guard(new InstanceOfGuard(DateTimeInterface::class))
 ->build();
```

If an invalid value is passed:

    InvalidArgumentException will be thrown.

------------------------------------------------------------------------

# API

## SortedCollection Interface

``` php
interface SortedCollection extends Countable, IteratorAggregate
{
    public function add(mixed $value): void;
    public function remove(mixed $value): bool;
    public function contains(mixed $value): bool;
    public function toArray(): array;
}
```

### Behavior Notes

-   `remove()` removes **one occurrence**.
-   Equality is defined by comparator.
-   `toArray()` always returns sorted values.
-   Iteration preserves sorted order.

------------------------------------------------------------------------

# Architecture Overview

    Oncesk\SortedCollection
    │
    ├── Contract        → Public API
    ├── Impl            → Storage backends
    │     ├── SortedLinkedList
    │     └── SortedArrayList
    │
    ├── Decorator       → Additional behaviors
    │     ├── TypeCheckedSortedCollection
    │     └── UniqueSortedCollection
    │
    ├── Validation      → Guards
    ├── Support         → Enums
    └── Builder         → Fluent configuration

------------------------------------------------------------------------

# Backends

## SortedLinkedList

-   Singly linked list
-   Insert: O(n)
-   Contains: O(n) (early exit)
-   Remove: O(n)

## SortedArrayList

-   Array-backed implementation
-   Insert: O(log n) search + O(n) shift
-   Contains: O(log n)
-   Remove: O(log n) search + O(n) shift

### Note on PHP Performance

In PHP, array-backed implementations are often more memory efficient
than linked lists due to object overhead.

`SortedLinkedList` is provided as required by the task and for
educational completeness.

------------------------------------------------------------------------

# Design Principles

-   Separation of concerns (storage vs validation vs uniqueness)
-   Composition over inheritance
-   Open/Closed principle
-   Comparator-driven ordering
-   Fail-fast validation

------------------------------------------------------------------------

# Comparator Contract

The comparator must define a **strict weak ordering**:

-   Transitive
-   Anti-symmetric
-   Consistent equality (`compare(a,b) === 0`)

Incorrect comparators may lead to undefined behavior.

------------------------------------------------------------------------

# Testing

Run tests:

``` bash
composer test
```

------------------------------------------------------------------------

# Future Extensions

Possible enhancements:

-   SkipList backend (O(log n) expected)
-   Immutable variant
-   Range queries
-   Key-based uniqueness
-   Performance benchmarking tools

------------------------------------------------------------------------

# License

MIT
