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

use Slpxxv\Stdlib\Map\Map;
use Slpxxv\Stdlib\Tests\Fixture\Foo;
use Slpxxv\Stdlib\Exception\KeyNotFoundException;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Map::class)]
#[CoversClass(KeyNotFoundException::class)]
class MapTest extends \PHPUnit\Framework\TestCase
{
    public function testKeys(): void {
        $foo1 = new Foo(1, 'foo1');
        $foo2 = new Foo(2, 'foo2');

        $map = new Map([$foo1, $foo2]);

        self::assertSame([0, 1], $map->keys());
        self::assertSame($foo1, $map->first());
        self::assertSame($foo2, $map->last());
    }

    public function testPut(): void {
        $map = new Map();

        self::assertNull($map->put(1, new Foo(1, 'foo1')));
    }

    public function testPutReturnsPreviousValue(): void {
        $foo1 = new Foo(1, 'foo1');
        $foo2 = new Foo(2, 'foo2');

        $map = new Map();
        $map->put(1, $foo1);

        self::assertSame($foo1, $map->put(1, $foo2));
        self::assertSame($foo2, $map->get(1));
    }

    public function testRemoveReturnsRemovedValue(): void {
        $foo = new Foo(1, 'foo1');

        $map = new Map();
        $map->put(1, $foo);

        self::assertSame($foo, $map->remove(1));
        self::assertNull($map->get(1));
    }

    public function testGet(): void {
        $foo = new Foo(1, 'foo1');
        $map = new Map([$foo]);

        self::assertSame($foo, $map->get(0));
    }

    public function testGetReturnsDefaultValueIfNotFound(): void {
        $foo = new Foo(1, 'foo1');
        $map = new Map([$foo]);

        self::assertSame($foo, $map->get(2, $foo));
    }

    public function testArrayAppendWithoutKeyIsRejected(): void {
        $map = new Map();

        self::expectException(\InvalidArgumentException::class);
        $map[] = 'value';
    }

    public function testRemoveMissingKeyReturnsNull(): void {
        self::assertNull((new Map())->remove('missing'));
    }

    public function testNullValueIsDifferentFromMissingKey(): void {
        $map = new Map(['present' => null]);

        self::assertTrue($map->has('present'));
        self::assertNull($map->require('present'));
        self::assertSame('fallback', $map->get('missing', 'fallback'));
    }

    public function testRequireThrowsForMissingKey(): void {
        self::expectException(KeyNotFoundException::class);
        (new Map())->require('missing');
    }

    public function testMapOperationsReturnNewMaps(): void {
        $map = new Map(['a' => 1, 'b' => 2]);
        $merged = $map->merge(['b' => 3, 'c' => 4], static fn(int $old, int $new): int => $old + $new);

        self::assertSame(['a' => 1, 'b' => 2], $map->toArray());
        self::assertSame(['a' => 1, 'b' => 5, 'c' => 4], $merged->toArray());
        self::assertSame(['a' => 10, 'b' => 20], $map->mapValues(static fn(int $v): int => $v * 10)->toArray());
        self::assertSame(['b' => 2], $map->filterKeys(static fn(string $key): bool => $key === 'b')->toArray());
        self::assertSame([1, 2], $map->values()->toArray());
    }

    public function testAppendingWithoutAKeyNamesTheValue(): void {
        $map = new Map();

        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage("Key must be provided for value 'foo'");

        $map[] = 'foo';
    }
}
