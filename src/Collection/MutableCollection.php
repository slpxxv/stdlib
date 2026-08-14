<?php

declare(strict_types=1);

namespace Slpxxv\Stdlib\Collection;

/**
 * @template TKey of array-key
 * @template TValue
 *
 * @extends CollectionInterface<TKey, TValue>
 */
interface MutableCollection extends CollectionInterface
{
    /**
     * @param TKey $key
     * @param TValue $value
     */
    public function set(int|string $key, mixed $value): void;

    /** @param TKey $key */
    public function remove(int|string $key): bool;

    public function clear(): void;
}
