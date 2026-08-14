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

use Slpxxv\Stdlib\Collection;

/**
 * @template TValue
 *
 * @extends \Slpxxv\Stdlib\Collection<TValue>
 */
interface SetInterface extends Collection
{
    /**
     * Get all items from collection.
     *
     * @return array<array-key, TValue>
     */
    public function all(): array;

    /**
     * Adds specify element to the collection.
     *
     * @param TValue $element
     *
     */
    public function add(mixed $element): void;

    /**
     * Returns `true` if collection contains specify element.
     *
     * @param TValue $element
     *
     */
    public function contains(mixed $element, bool $strict = false): bool;

    /** @param TValue $element */
    public function remove(mixed $element, bool $strict = true): bool;

    public function union(self $other): static;

    public function intersect(self $other): static;

    public function diff(self $other): static;

    public function symmetricDiff(self $other): static;

    public function isSubsetOf(self $other): bool;

    public function isSupersetOf(self $other): bool;
}
