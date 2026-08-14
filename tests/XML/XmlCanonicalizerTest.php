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

namespace Slpxxv\Stdlib\Tests\XML;

use DOMDocument;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Slpxxv\Stdlib\XML\CanonicalizationAlgorithm;
use Slpxxv\Stdlib\XML\XmlCanonicalizer;

#[CoversClass(CanonicalizationAlgorithm::class)]
#[CoversClass(XmlCanonicalizer::class)]
final class XmlCanonicalizerTest extends TestCase
{
    public function testCanonicalizesUsingTypedAlgorithm(): void {
        $document = new DOMDocument();
        $document->loadXML('<root z="2" a="1"><!-- comment --><child/></root>');

        self::assertSame(
            '<root a="1" z="2"><child></child></root>',
            XmlCanonicalizer::canonicalize(
                $document,
                CanonicalizationAlgorithm::Inclusive,
            ),
        );
    }

    public function testAlgorithmExposesItsBehavior(): void {
        self::assertTrue(CanonicalizationAlgorithm::Exclusive->isExclusive());
        self::assertFalse(CanonicalizationAlgorithm::Inclusive->isExclusive());
        self::assertTrue(CanonicalizationAlgorithm::ExclusiveWithComments->includesComments());
    }
}
