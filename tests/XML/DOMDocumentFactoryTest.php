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
use Slpxxv\Stdlib\XML\DOMDocumentFactory;
use Slpxxv\Stdlib\XML\Exception\DOMException;
use Slpxxv\Stdlib\XML\Exception\UnparseableException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DOMDocumentFactory::class)]
#[CoversClass(UnparseableException::class)]
class DOMDocumentFactoryTest extends TestCase
{
    public function testCreateMethodCreatesNewDOMDocumentInstance(): void {
        $document = DOMDocumentFactory::create('1.1', 'ISO-8859-1');

        self::assertInstanceOf(DOMDocument::class, $document);
        self::assertSame('1.1', $document->xmlVersion);
        self::assertSame('ISO-8859-1', $document->encoding);
    }

    public function testFromStringMethodCreatesNewDOMDocumentInstanceFromXMLString(): void {
        $document = DOMDocumentFactory::fromString('<root></root>');

        self::assertInstanceOf(DOMDocument::class, $document);
        self::assertSame('root', $document->documentElement?->tagName);
    }

    public function testFromStringMethodThrowsUnparseableExceptionIfXMLStringIsInvalid(): void {
        self::expectException(UnparseableException::class);
        DOMDocumentFactory::fromString('<root></foo>');
    }

    public function testFromStringRejectsDoctype(): void {
        self::expectException(DOMException::class);
        self::expectExceptionMessage('DOCTYPE node is not allowed');

        DOMDocumentFactory::fromString('<!DOCTYPE root><root/>');
    }

    public function testFromStringMethodSetsInternalErrorsOfXMLParserToTrueAndRestoresThemToPreviousState(): void {
        \libxml_clear_errors();

        $previousState = libxml_use_internal_errors(false);
        DOMDocumentFactory::fromString('<root></root>');

        $restoredState = libxml_use_internal_errors();
        libxml_use_internal_errors($previousState);

        self::assertFalse($restoredState);
    }

    public function testInternalErrorStateIsRestoredAfterException(): void {
        $previousState = libxml_use_internal_errors(false);

        try {
            DOMDocumentFactory::fromString('<invalid>');
        } catch (UnparseableException) {
            self::assertFalse(libxml_use_internal_errors());
        } finally {
            libxml_use_internal_errors($previousState);
        }
    }
}
