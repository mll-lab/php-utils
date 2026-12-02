<?php declare(strict_types=1);

namespace MLL\Utils\Tests;

use MLL\Utils\CollectionUtil;
use PHPUnit\Framework\TestCase;

final class CollectionUtilTest extends TestCase
{
    public function testGeneratorWithRepeatedKeysKeepsEveryValue(): void
    {
        $generator = (static function (): \Generator {
            yield from ['a', 'b'];
            yield from ['c', 'd'];
        })();

        self::assertSame(['a', 'b', 'c', 'd'], CollectionUtil::fromValues($generator)->all());
    }

    public function testAssociativeArrayDropsKeys(): void
    {
        self::assertSame([1, 2], CollectionUtil::fromValues(['x' => 1, 'y' => 2])->all());
    }

    public function testSparseArrayIsReindexed(): void
    {
        self::assertSame([1, 2], CollectionUtil::fromValues([3 => 1, 7 => 2])->all());
    }

    public function testEmptyIterable(): void
    {
        self::assertSame([], CollectionUtil::fromValues([])->all());
    }
}
