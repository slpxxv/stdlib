<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Collection;

/**
 * @template TKey of array-key
 * @template-covariant TValue
 *
 * @extends \IteratorAggregate<TKey, TValue>
 */
interface ReadableCollection extends \Countable, \IteratorAggregate
{
    public function isEmpty(): bool;

    /** @return array<TKey, TValue> */
    public function toArray(): array;
}
