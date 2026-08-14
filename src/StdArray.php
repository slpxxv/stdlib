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

/**
 * @template TValue
 *
 * @implements \Slpxxv\Stdlib\StdArrayInterface<TValue>
 * @extends \Slpxxv\Stdlib\ArrayCollection<array-key, TValue>
 * @psalm-suppress MethodSignatureMismatch
 */
class StdArray extends ArrayCollection implements StdArrayInterface
{
}
