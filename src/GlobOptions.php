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

final readonly class GlobOptions
{
    public function __construct(public int $flags = 0) {
    }

    public function with(int $flag): self {
        return new self($this->flags | $flag);
    }

    public function without(int $flag): self {
        return new self($this->flags & ~$flag);
    }
}
