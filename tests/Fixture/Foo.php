<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Tests\Fixture;

class Foo
{
    public function __construct(
        public int $id,
        public string $name
    ) {
    }
}
