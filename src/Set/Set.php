<?php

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
 */
class Set extends StdArray implements SetInterface
{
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
        $this->data[] = $element;
    }

    /**
     * @inheritDoc
     */
    public function contains(mixed $element, bool $strict = false): bool {
        return \in_array($element, $this->data, $strict);
    }
}
