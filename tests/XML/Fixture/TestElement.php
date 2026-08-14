<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Tests\XML\Fixture;

use Slpxxv\Stdlib\XML\AbstractElement;

final class TestElement extends AbstractElement
{
    protected static function getNamespacePrefix(): ?string {
        return null;
    }

    protected static function getNamespaceURI(): string {
        return 'urn:test';
    }

    public function toXML(/* phpcs:ignore */ ?\DOMElement $parent = null): \DOMElement {
        throw new \LogicException('Not needed by this test.');
    }
}
