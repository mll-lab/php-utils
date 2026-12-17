<?php declare(strict_types=1);

namespace MLL\Utils\Tests;

use MLL\Utils\ArrayUtil;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ArrayUtilTest extends TestCase
{
    /**
     * @dataProvider stringKeyedArrays
     *
     * @param array<mixed> $array
     */
    #[DataProvider('stringKeyedArrays')]
    public function testRecognizesStringKeyedArrays(bool $expected, array $array): void
    {
        self::assertSame($expected, ArrayUtil::hasOnlyStringKeys($array));
    }

    /** @return iterable<string, array{bool, array<mixed>}> */
    public static function stringKeyedArrays(): iterable
    {
        yield 'empty array' => [true, []];
        yield 'associative array' => [true, ['driver' => 'local', 'throw' => true]];
        yield 'list' => [false, ['local', true]];
        yield 'mixed keys' => [false, ['driver' => 'local', 0 => true]];
        yield 'numeric string key becomes int' => [false, ['1' => 'local']];
    }
}
