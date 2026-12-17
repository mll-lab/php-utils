<?php declare(strict_types=1);

namespace MLL\Utils;

/**
 * @see \MLL\Utils\Tests\ArrayUtilTest
 */
class ArrayUtil
{
    /**
     * Narrows the key type for static analysis without copying the array.
     *
     * @template TValue
     *
     * @param array<TValue> $array
     *
     * @phpstan-assert-if-true array<string, TValue> $array
     */
    public static function hasOnlyStringKeys(array $array): bool
    {
        foreach (array_keys($array) as $key) {
            if (! is_string($key)) {
                return false;
            }
        }

        return true;
    }
}
