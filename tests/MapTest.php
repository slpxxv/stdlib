<?php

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
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Map::class)]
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
}
