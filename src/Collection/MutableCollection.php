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

namespace Slpxxv\Stdlib\Collection;

/**
 * @template TKey of array-key
 * @template TValue
 *
 * @extends CollectionInterface<TKey, TValue>
 */
interface MutableCollection extends CollectionInterface
{
    /**
     * @param TKey $key
     * @param TValue $value
     */
    public function set(int|string $key, mixed $value): void;

    /** @param TKey $key */
    public function remove(int|string $key): bool;

    public function clear(): void;
}
