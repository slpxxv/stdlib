<?php

namespace Slpxxv\Stdlib\Exception;

final class KeyNotFoundException extends \OutOfBoundsException implements StdlibException
{
    public static function forKey(int|string $key): self
    {
        return new self(sprintf('Key %s does not exist.', var_export($key, true)));
    }
}
