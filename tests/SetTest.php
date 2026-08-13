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

use Slpxxv\Stdlib\Set\Set;
use Slpxxv\Stdlib\Tests\Fixture\Foo;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Set::class)]
class SetTest extends \PHPUnit\Framework\TestCase
{
    public function testAllReturnsAllElements(): void {
        $foo1 = new Foo(1, 'foo1');
        $foo2 = new Foo(2, 'foo2');

        $set = new Set([$foo1, $foo2]);

        self::assertSame([$foo1, $foo2], $set->all());
        self::assertCount(2, $set->all());
    }

    public function testAdd(): void {
        $foo1 = new Foo(1, 'foo1');

        $set = new Set();
        $set->add($foo1);

        self::assertSame([$foo1], $set->all());
        self::assertSame($foo1, $set->first());
    }

    public function testContains(): void {
        $foo1 = new Foo(1, 'foo1');
        $foo2 = new Foo(2, 'foo2');

        $set = new Set([$foo1, $foo2]);

        self::assertTrue($set->contains($foo1));
        self::assertTrue($set->contains($foo2));
        self::assertFalse($set->contains(new Foo(3, 'foo3')));
    }

    public function testContainsCanUseStrictComparison(): void {
        $value = new Foo(1, 'foo');
        $equalValue = new Foo(1, 'foo');
        $set = new Set([$value]);

        self::assertTrue($set->contains($equalValue));
        self::assertFalse($set->contains($equalValue, true));
        self::assertTrue($set->contains($value, true));
    }
}
