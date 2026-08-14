<?php

/*
 * This file is part of the slpxxv/stdlib.
 *
 * Copyright (C) 2023-2026 Dominik Szamburski
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE.md file for details.
 */

namespace Slpxxv\Stdlib;

/**
 * A repeatable, lazily evaluated sequence.
 *
 * The supplied factory is invoked for every iteration. It must therefore
 * return a fresh iterable when the underlying source is not rewindable.
 *
 * @template TKey of array-key
 * @template TValue
 *
 * @implements \IteratorAggregate<TKey, TValue>
 */
final class LazySequence implements \IteratorAggregate
{
    /** @var \Closure(): iterable<TKey, TValue> */
    private readonly \Closure $factory;

    /** @param callable(): iterable<TKey, TValue> $factory */
    public function __construct(callable $factory)
    {
        $this->factory = \Closure::fromCallable($factory);
    }

    /**
     * @template TInputKey of array-key
     * @template TInputValue
     *
     * @param iterable<TInputKey, TInputValue> $items
     * @return self<TInputKey, TInputValue>
     */
    public static function fromIterable(iterable $items): self
    {
        if ($items instanceof \Iterator) {
            throw new \InvalidArgumentException(
                'A bare Iterator may not be repeatable; pass a factory callable instead.'
            );
        }

        return new self(static fn(): iterable => $items);
    }

    /** @return \Traversable<TKey, TValue> */
    public function getIterator(): \Traversable
    {
        yield from ($this->factory)();
    }

    /**
     * @template TOutput
     * @param callable(TValue, TKey): TOutput $callback
     * @return self<TKey, TOutput>
     */
    public function map(callable $callback): self
    {
        return new self(function () use ($callback): iterable {
            foreach ($this as $key => $value) {
                yield $key => $callback($value, $key);
            }
        });
    }

    /**
     * @param callable(TValue, TKey): bool $predicate
     * @return self<TKey, TValue>
     */
    public function filter(callable $predicate): self
    {
        return new self(function () use ($predicate): iterable {
            foreach ($this as $key => $value) {
                if ($predicate($value, $key)) {
                    yield $key => $value;
                }
            }
        });
    }

    /** @return self<TKey, TValue> */
    public function take(int $limit): self
    {
        if ($limit < 0) {
            throw new \InvalidArgumentException('The limit must be greater than or equal to zero.');
        }

        return new self(function () use ($limit): iterable {
            if ($limit === 0) {
                return;
            }

            $consumed = 0;

            foreach ($this as $key => $value) {
                if ($consumed++ >= $limit) {
                    break;
                }

                yield $key => $value;
            }
        });
    }

    /** @return array<TKey, TValue> */
    public function toArray(): array
    {
        return iterator_to_array($this);
    }
}
