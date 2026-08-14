<?php

/*
 * This file is part of the slpxxv/stdlib.
 *
 * Copyright (C) 2023-2026 Dominik Szamburski
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE.md file for details.
 */

namespace Slpxxv\Stdlib\Map;

use Slpxxv\Stdlib\StdArray;
use Slpxxv\Stdlib\Exception\KeyNotFoundException;

/**
 * @template TKey of array-key
 * @template TValue
 *
 * @extends \Slpxxv\Stdlib\StdArray<TValue>
 * @implements \Slpxxv\Stdlib\Map\MapInterface<TKey, TValue>
 */
class Map extends StdArray implements MapInterface
{
    /** @var array<TKey, TValue> */
    protected array $data = [];

    /**
     * @inheritDoc
     *
     * @param TKey|null $offset
     * @param TValue $value
     */
    public function offsetSet(mixed $offset, mixed $value): void {
        if ($offset === null) {
            throw new \InvalidArgumentException(
                'Key must be provided for value ' .
                \var_export($value, true)
            );
        }

        $this->data[$offset] = $value;
    }

    /**
     * @inheritDoc
     */
    public function keys(): array {
        return \array_keys($this->data);
    }

    public function has(int|string $key): bool {
        return \array_key_exists($key, $this->data);
    }

    /**
     * @inheritDoc
     */
    public function put(int|string $key, mixed $value): mixed {
        $previous = $this->get($key);
        $this[$key] = $value;

        return $previous;
    }

    /**
     * @inheritDoc
     */
    public function get(int|string $key, mixed $default = null): mixed {
        return $this->has($key) ? $this->data[$key] : $default;
    }

    public function require(int|string $key): mixed {
        if (!$this->has($key)) {
            throw KeyNotFoundException::forKey($key);
        }

        return $this->data[$key];
    }

    /**
     * @inheritDoc
     */
    public function remove(int|string $key): mixed {
        $previousValue = $this->get($key);
        unset($this[$key]);

        return $previousValue;
    }

    public function entries(): iterable {
        foreach ($this->data as $key => $value) {
            yield $key => ['key' => $key, 'value' => $value];
        }
    }

    public function putIfAbsent(int|string $key, mixed $value): mixed {
        if (!$this->has($key)) {
            $this->data[$key] = $value;
        }

        return $this->data[$key];
    }

    public function replace(int|string $key, mixed $value): mixed {
        $previous = $this->require($key);
        $this->data[$key] = $value;

        return $previous;
    }

    public function merge(iterable $values, ?callable $resolve = null): self {
        $result = clone $this;

        foreach ($values as $key => $value) {
            if ($result->has($key) && $resolve !== null) {
                $value = $resolve($result->data[$key], $value, $key);
            }

            $result->data[$key] = $value;
        }

        return $result;
    }

    public function mapValues(callable $callback): self {
        $result = [];

        foreach ($this->data as $key => $value) {
            $result[$key] = $callback($value, $key);
        }

        return new self($result);
    }

    public function filterKeys(callable $callback): self {
        $result = [];

        foreach ($this->data as $key => $value) {
            if ($callback($key)) {
                $result[$key] = $value;
            }
        }

        return new self($result);
    }
}
