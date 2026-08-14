<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Slpxxv\Stdlib\LazySequence;

#[CoversClass(LazySequence::class)]
final class LazySequenceTest extends TestCase
{
    public function testEvaluationIsLazyAndRepeatable(): void {
        $calls = 0;
        $sequence = new LazySequence(static function () use (&$calls): iterable {
            ++$calls;
            yield 1;
            yield 2;
        });

        self::assertSame(0, $calls);
        self::assertSame([2, 4], $sequence->map(static fn(int $v): int => $v * 2)->toArray());
        self::assertSame([1, 2], $sequence->toArray());
        self::assertSame(2, $calls);
    }

    public function testFilterAndTakePreserveKeys(): void {
        $sequence = new LazySequence(static function (): iterable {
            yield 'a' => 1;
            yield 'b' => 2;
            yield 'c' => 3;
        });

        self::assertSame(
            ['b' => 2],
            $sequence->filter(static fn(int $v): bool => $v > 1)->take(1)->toArray(),
        );
    }

    public function testNegativeLimitIsRejected(): void {
        self::expectException(\InvalidArgumentException::class);
        (new LazySequence(static fn(): iterable => []))->take(-1);
    }

    public function testBareIteratorIsRejected(): void {
        self::expectException(\InvalidArgumentException::class);
        LazySequence::fromIterable(new \ArrayIterator([1]));
    }
}
