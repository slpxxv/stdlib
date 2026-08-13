<?php

namespace Slpxxv\Stdlib\Set;

use Slpxxv\Stdlib\Collection;

/**
 * @template TValue
 *
 * @extends \Slpxxv\Stdlib\Collection<TValue>
 */
interface SetInterface extends Collection
{
    /**
     * Get all items from collection.
     *
     * @return array<array-key, TValue>
     */
    public function all(): array;

    /**
     * Adds specify element to the collection.
     *
     * @param TValue $element
     * @return void
     *
     */
    public function add(mixed $element): void;

    /**
     * Returns `true` if collection contains specify element.
     *
     * @param TValue $element
     * @param bool $strict
     *
     * @return bool
     */
    public function contains(mixed $element, bool $strict = false): bool;

    /** @param TValue $element */
    public function remove(mixed $element, bool $strict = true): bool;

    public function union(self $other): static;

    public function intersect(self $other): static;

    public function diff(self $other): static;

    public function symmetricDiff(self $other): static;

    public function isSubsetOf(self $other): bool;

    public function isSupersetOf(self $other): bool;
}
