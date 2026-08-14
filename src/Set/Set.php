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

namespace Slpxxv\Stdlib\Set;

use Slpxxv\Stdlib\StdArray;

/**
 * @template TValue
 *
 * @extends \Slpxxv\Stdlib\StdArray<TValue>
 * @implements \Slpxxv\Stdlib\Set\SetInterface<TValue>
 * @psalm-consistent-constructor
 * @psalm-suppress MethodSignatureMismatch
 */
class Set extends StdArray implements SetInterface
{
    /** @param array<array-key, TValue> $data */
    public function __construct(array $data = []) {
        parent::__construct();

        foreach ($data as $value) {
            $this->add($value);
        }
    }

    /**
     * @inheritDoc
     */
    public function all(): array {
        return $this->data;
    }

    /**
     * @inheritDoc
     */
    public function add(mixed $element): void {
        if (!$this->contains($element, true)) {
            $this->data[] = $element;
        }
    }

    /**
     * @inheritDoc
     */
    public function contains(mixed $element, bool $strict = false): bool {
        return \in_array($element, $this->data, $strict);
    }

    public function remove(mixed $element, bool $strict = true): bool {
        foreach ($this->data as $key => $value) {
            if ($strict ? $value === $element : $value == $element) {
                unset($this->data[$key]);
                $this->data = \array_values($this->data);
                return true;
            }
        }

        return false;
    }

    public function union(SetInterface $other): static {
        $result = clone $this;
        foreach ($other as $value) {
            $result->add($value);
        }
        return $result;
    }

    public function intersect(SetInterface $other): static {
        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static(\array_values(\array_filter(
            $this->data,
            static fn(mixed $value): bool => $other->contains($value, true),
        )));
    }

    public function diff(SetInterface $other): static {
        /** @psalm-suppress UnsafeGenericInstantiation */
        return new static(\array_values(\array_filter(
            $this->data,
            static fn(mixed $value): bool => !$other->contains($value, true),
        )));
    }

    public function symmetricDiff(SetInterface $other): static {
        return $this->diff($other)->union($other->diff($this));
    }

    public function isSubsetOf(SetInterface $other): bool {
        foreach ($this->data as $value) {
            if (!$other->contains($value, true)) {
                return false;
            }
        }
        return true;
    }

    public function isSupersetOf(SetInterface $other): bool {
        return $other->isSubsetOf($this);
    }
}
