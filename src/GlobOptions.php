<?php

namespace Slpxxv\Stdlib;

final readonly class GlobOptions
{
    public function __construct(public int $flags = 0)
    {
    }

    public function with(int $flag): self
    {
        return new self($this->flags | $flag);
    }

    public function without(int $flag): self
    {
        return new self($this->flags & ~$flag);
    }
}
