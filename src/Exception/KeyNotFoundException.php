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

namespace Slpxxv\Stdlib\Exception;

final class KeyNotFoundException extends \OutOfBoundsException implements StdlibException
{
    public static function forKey(int|string $key): self {
        return new self(sprintf('Key %s does not exist.', var_export($key, true)));
    }
}
