<?php

declare(strict_types=1);

/*
 * This file is part of the slpxxv/stdlib.
 *
 * Copyright (C) 2023-2026 Dominik Szamburski
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE.md file for details.
 */

namespace Slpxxv\Stdlib\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Slpxxv\Stdlib\ArrayCollection;

#[CoversClass(ArrayCollection::class)]
final class ArrayCollectionTest extends TestCase
{
    public function testCreatesCollectionFromGeneratorAndPreservesKeys(): void {
        $collection = ArrayCollection::fromIterable((static function (): iterable {
            yield 'first' => 1;
            yield 'second' => 2;
        })());

        self::assertSame(['first' => 1, 'second' => 2], $collection->toArray());
        self::assertFalse($collection->isEmpty());
    }

    public function testFunctionalOperationsDoNotMutateSource(): void {
        $source = new ArrayCollection(['a' => 1, 'b' => 2, 'c' => 3]);
        $result = $source
            ->filter(static fn(int $value): bool => $value > 1)
            ->map(static fn(int $value): int => $value * 10);

        self::assertSame(['a' => 1, 'b' => 2, 'c' => 3], $source->toArray());
        self::assertSame(['b' => 20, 'c' => 30], $result->toArray());
        self::assertSame([20, 30], $result->values()->toArray());
    }

    public function testReduceFindAndPredicates(): void {
        $collection = new ArrayCollection([1, 2, null]);

        self::assertSame(3, $collection->reduce(
            static fn(int $sum, ?int $value): int => $sum + ($value ?? 0),
            0,
        ));
        self::assertSame(2, $collection->find(static fn(?int $value): bool => $value === 2));
        self::assertTrue($collection->any(static fn(?int $value): bool => $value === null));
        self::assertTrue($collection->every(static fn(?int $value): bool => $value === null || $value > 0));
        self::assertSame(1, $collection->firstOrNull());
        self::assertNull((new ArrayCollection())->firstOrNull());
        self::assertNull((new ArrayCollection())->lastOrNull());
    }

    public function testFindOrFailThrowsWhenNoElementMatches(): void {
        self::expectException(\RuntimeException::class);
        (new ArrayCollection([1]))->findOrFail(static fn(int $value): bool => $value > 1);
    }

    public function testFindOrFailReturnsTheFirstMatchingElement(): void {
        $collection = new ArrayCollection([1, 2, 3]);

        self::assertSame(2, $collection->findOrFail(static fn(int $value): bool => $value > 1));
    }

    public function testAnyChecksTheElements(): void {
        $collection = new ArrayCollection([1, 2, 3]);

        self::assertTrue($collection->any(static fn(int $value): bool => $value === 3));
        self::assertFalse($collection->any(static fn(int $value): bool => $value > 3));
    }
}
