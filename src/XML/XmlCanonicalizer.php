<?php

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
