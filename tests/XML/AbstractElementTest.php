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
use Slpxxv\Stdlib\XML\AbstractElement;
use Slpxxv\Stdlib\XML\Exception\MissingAttributeException;
use Slpxxv\Stdlib\Tests\XML\Fixture\TestElement;

#[CoversClass(AbstractElement::class)]
final class AbstractElementTest extends TestCase
{
    public function testReadsRequiredAndOptionalAttributes(): void {
        $element = $this->element('<root required="value"/>');

        self::assertSame('value', TestElement::getAttribute($element, 'required'));
        self::assertSame('value', TestElement::getOptionalAttribute($element, 'required', 'default'));
        self::assertSame('default', TestElement::getOptionalAttribute($element, 'missing', 'default'));
        self::assertNull(TestElement::getOptionalAttribute($element, 'missing'));
    }

    public function testMissingRequiredAttributeThrowsException(): void {
        self::expectException(MissingAttributeException::class);
        self::expectExceptionMessage("Attribute 'missing' was missing.");

        TestElement::getAttribute($this->element('<root/>'), 'missing');
    }

    private function element(string $xml): \DOMElement {
        $document = new DOMDocument();
        $document->loadXML($xml);

        return $document->documentElement;
    }
}
