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

namespace Slpxxv\Stdlib\XML\Exception;

class UnparseableException extends \RuntimeException
{
    public function __construct(\LibXMLError $error) {
        $message = \sprintf(
            'Unable to parse XML: "%s" in "%s" at line "%d" on column "%d"',
            $error->message,
            $error->file ?: '(string)',
            $error->line,
            $error->column,
        );

        parent::__construct($message, $error->code);
    }
}
