<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Collection;

/**
 * @template TKey of array-key
 * @template TValue
 *
 * @extends ReadableCollection<TKey, TValue>
 * @extends \ArrayAccess<TKey, TValue>
 */
interface CollectionInterface extends ReadableCollection, \ArrayAccess
{
}
