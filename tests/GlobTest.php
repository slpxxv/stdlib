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

use Slpxxv\Stdlib\Glob;
use Slpxxv\Stdlib\GlobOptions;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Glob::class)]
#[CoversClass(GlobOptions::class)]
class GlobTest extends \PHPUnit\Framework\TestCase
{
    public function testNonMatchingGlobReturnsEmptyArray(): void {
        $results = Glob::glob(
            __DIR__ . '/Fixture/does-not-exist-*.php',
            Glob::GLOB_BRACE,
        );

        self::assertSame([], $results);
    }

    public function testGlobWithFlags(): void {
        $pattern = __DIR__ . '/*.php';
        $expected = \glob($pattern, \GLOB_NOSORT);

        $result = Glob::glob($pattern, Glob::GLOB_NOSORT);

        self::assertSame($expected, $result);
    }

    public function testGlobWithInvalidPattern(): void {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('Pattern exceeds the maximum allowed length of 4096 characters');

        Glob::glob('/' . \str_repeat('spark', 10000));
    }

    public function testImmutableOptionsCanBeCombined(): void {
        $base = new GlobOptions();
        $options = $base->with(Glob::GLOB_NOSORT)->with(Glob::GLOB_ONLYDIR);

        self::assertSame(0, $base->flags);
        self::assertSame(Glob::GLOB_NOSORT | Glob::GLOB_ONLYDIR, $options->flags);
    }

    public function testFlagsAreCombined(): void {
        $result = Glob::glob(__DIR__ . '/*', Glob::GLOB_MARK | Glob::GLOB_ONLYDIR);

        self::assertContains(__DIR__ . '/Fixture/', $result);
        self::assertNotContains(__FILE__, $result);
    }
}
