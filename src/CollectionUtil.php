<?php declare(strict_types=1);

namespace MLL\Utils;

use Illuminate\Support\Collection;

/**
 * @see \MLL\Utils\Tests\CollectionUtilTest
 */
final class CollectionUtil
{
    /**
     * Collect the values of an iterable into a list, dropping its keys.
     *
     * Unlike `new Collection($traversable)`, this keeps every value of a generator
     * that repeats keys, e.g. through multiple `yield from`.
     *
     * @template TValue
     *
     * @param iterable<mixed, TValue> $values
     *
     * @return Collection<int, TValue>
     */
    public static function fromValues(iterable $values): Collection
    {
        if ($values instanceof \Traversable) {
            return new Collection(iterator_to_array($values, false));
        }

        return new Collection(array_values($values));
    }
}
