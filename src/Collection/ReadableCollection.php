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
 * @template-covariant TValue
 *
 * @extends \IteratorAggregate<TKey, TValue>
 */
interface ReadableCollection extends \Countable, \IteratorAggregate
{
    public function isEmpty(): bool;

    /** @return array<TKey, TValue> */
    public function toArray(): array;
}
