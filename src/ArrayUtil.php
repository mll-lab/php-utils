<?php declare(strict_types=1);

namespace MLL\Utils;

/**
 * @see \MLL\Utils\Tests\ArrayUtilTest
 */
class ArrayUtil
{
    /**
     * @template TValue
     *
     * @param array<TValue> $array
     *
     * @phpstan-assert-if-true array<string, TValue> $array
     */
    public static function hasOnlyStringKeys(array $array): bool
    {
        foreach ($array as $key => $_) {
            if (! is_string($key)) {
                return false;
            }
        }

        return true;
    }
}
