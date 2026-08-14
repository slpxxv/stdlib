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

namespace Slpxxv\Stdlib\XML;

enum CanonicalizationAlgorithm: string
{
    case Inclusive = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
    case InclusiveWithComments = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315#WithComments';
    case Exclusive = 'http://www.w3.org/2001/10/xml-exc-c14n#';
    case ExclusiveWithComments = 'http://www.w3.org/2001/10/xml-exc-c14n#WithComments';

    public function isExclusive(): bool {
        return $this === self::Exclusive || $this === self::ExclusiveWithComments;
    }

    public function includesComments(): bool {
        return $this === self::InclusiveWithComments || $this === self::ExclusiveWithComments;
    }
}
