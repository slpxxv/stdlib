<?php

namespace Slpxxv\Stdlib\Tests\XML;

use DOMDocument;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Slpxxv\Stdlib\XML\AbstractElement;
use Slpxxv\Stdlib\XML\Exception\MissingAttributeException;

#[CoversClass(AbstractElement::class)]
final class AbstractElementTest extends TestCase
{
    public function testReadsRequiredAndOptionalAttributes(): void {
        $element = self::element('<root required="value"/>');

        self::assertSame('value', TestElement::getAttribute($element, 'required'));
        self::assertSame('value', TestElement::getOptionalAttribute($element, 'required', 'default'));
        self::assertSame('default', TestElement::getOptionalAttribute($element, 'missing', 'default'));
        self::assertNull(TestElement::getOptionalAttribute($element, 'missing'));
    }

    public function testMissingRequiredAttributeThrowsException(): void {
        self::expectException(MissingAttributeException::class);
        self::expectExceptionMessage("Attribute 'missing' was missing.");

        TestElement::getAttribute(self::element('<root/>'), 'missing');
    }

    private static function element(string $xml): \DOMElement {
        $document = new DOMDocument();
        $document->loadXML($xml);

        return $document->documentElement;
    }
}

final class TestElement extends AbstractElement
{
    protected static function getNamespacePrefix(): ?string {
        return null;
    }

    protected static function getNamespaceURI(): string {
        return 'urn:test';
    }

    public function toXML(?\DOMElement $parent = null): \DOMElement {
        throw new \LogicException('Not needed by this test.');
    }
}
