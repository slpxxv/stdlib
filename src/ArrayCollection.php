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

namespace Slpxxv\Stdlib;

use Slpxxv\Stdlib\Collection\CollectionInterface;

/**
 * @template TKey of array-key
 * @template TValue
 *
 * @implements CollectionInterface<TKey, TValue>
 * @psalm-consistent-constructor
 */
class ArrayCollection implements CollectionInterface
{
    /** @param array<TKey, TValue> $data */
    public function __construct(protected array $data = []) {
    }

    /**
     * @template TInputKey of array-key
     * @template TInputValue
     *
     * @param iterable<TInputKey, TInputValue> $items
     * @return static<TInputKey, TInputValue>
     */
    public static function fromIterable(iterable $items): static {
        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static(is_array($items) ? $items : iterator_to_array($items));
    }

    /** @return \Traversable<TKey, TValue> */
    public function getIterator(): \Traversable {
        return new \ArrayIterator($this->data);
    }

    /** @param TKey $offset */
    public function offsetExists(mixed $offset): bool {
        return array_key_exists($offset, $this->data);
    }

    /**
     * @param TKey $offset
     * @return TValue
     */
    public function offsetGet(mixed $offset): mixed {
        return $this->data[$offset];
    }

    /**
     * @param TKey|null $offset
     * @param TValue $value
     */
    public function offsetSet(mixed $offset, mixed $value): void {
        if ($offset === null) {
            /** @psalm-suppress InvalidPropertyAssignmentValue */
            $this->data[] = $value;
            return;
        }

        $this->data[$offset] = $value;
    }

    /** @param TKey $offset */
    public function offsetUnset(mixed $offset): void {
        unset($this->data[$offset]);
    }

    public function count(): int {
        return count($this->data);
    }

    public function clear(): void {
        $this->data = [];
    }

    public function isEmpty(): bool {
        return $this->data === [];
    }

    /** @deprecated Use isEmpty() instead. */
    public function empty(): bool {
        return $this->isEmpty();
    }

    /** @return array<TKey, TValue> */
    public function toArray(): array {
        return $this->data;
    }

    /**
     * @param callable(TValue, TKey): mixed $callback
     */
    public function each(callable $callback): static {
        foreach ($this->data as $key => $item) {
            if ($callback($item, $key) === false) {
                break;
            }
        }

        return $this;
    }

    /**
     * @param callable(TValue, TKey): bool $callback
     */
    public function filter(callable $callback): static {
        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static(array_filter($this->data, $callback, ARRAY_FILTER_USE_BOTH));
    }

    /**
     * @template TOutput
     * @param callable(TValue, TKey): TOutput $callback
     */
    public function map(callable $callback): static {
        $result = [];

        foreach ($this->data as $key => $value) {
            $result[$key] = $callback($value, $key);
        }

        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static($result);
    }

    /**
     * @template TAccumulator
     * @param callable(TAccumulator, TValue, TKey): TAccumulator $callback
     * @param TAccumulator $initial
     * @return TAccumulator
     */
    public function reduce(callable $callback, mixed $initial): mixed {
        $accumulator = $initial;

        foreach ($this->data as $key => $value) {
            $accumulator = $callback($accumulator, $value, $key);
        }

        return $accumulator;
    }

    public function values(): static {
        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static(array_values($this->data));
    }

    /**
     * @param callable(TValue, TKey): bool $predicate
     * @return TValue|null
     */
    public function find(callable $predicate): mixed {
        foreach ($this->data as $key => $value) {
            if ($predicate($value, $key)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param callable(TValue, TKey): bool $predicate
     * @return TValue
     */
    public function findOrFail(callable $predicate): mixed {
        foreach ($this->data as $key => $value) {
            if ($predicate($value, $key)) {
                return $value;
            }
        }

        throw new \RuntimeException('No matching element was found.');
    }

    /** @param callable(TValue, TKey): bool $predicate */
    public function any(callable $predicate): bool {
        foreach ($this->data as $key => $value) {
            if ($predicate($value, $key)) {
                return true;
            }
        }

        return false;
    }

    /** @param callable(TValue, TKey): bool $predicate */
    public function every(callable $predicate): bool {
        foreach ($this->data as $key => $value) {
            if (!$predicate($value, $key)) {
                return false;
            }
        }

        return true;
    }

    /** @return TValue */
    public function first(): mixed {
        $key = array_key_first($this->data);

        if ($key === null) {
            throw new \RuntimeException("Can't find a first element, array is empty.");
        }

        return $this->data[$key];
    }

    /** @return TValue|null */
    public function firstOrNull(): mixed {
        return $this->isEmpty() ? null : $this->first();
    }

    /** @return TValue */
    public function last(): mixed {
        $key = array_key_last($this->data);

        if ($key === null) {
            throw new \RuntimeException("Can't find a last element, array is empty.");
        }

        return $this->data[$key];
    }

    /** @return TValue|null */
    public function lastOrNull(): mixed {
        return $this->isEmpty() ? null : $this->last();
    }
}
