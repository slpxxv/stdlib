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
