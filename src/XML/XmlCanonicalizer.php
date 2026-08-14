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

use Slpxxv\Stdlib\XML\Exception\CanonicalizationException;

final class XmlCanonicalizer
{
    public static function canonicalize(
        \DOMNode $node,
        CanonicalizationAlgorithm $algorithm,
        ?array $xpaths = null,
        ?array $prefixes = null,
    ): string {
        $result = $node->C14N(
            $algorithm->isExclusive(),
            $algorithm->includesComments(),
            $xpaths,
            $prefixes,
        );

        if ($result === false) {
            throw new CanonicalizationException('Unable to canonicalize XML node.');
        }

        return $result;
    }
}
