<?php declare(strict_types=1);

use MLL\Utils\ArrayUtil;

use function PHPStan\Testing\assertType;

/** @param array<mixed> $decoded */
function narrowsDecodedJson(array $decoded): void
{
    if (ArrayUtil::hasOnlyStringKeys($decoded)) {
        assertType('array<string, mixed>', $decoded);
    }
}

/** @param array<int|string, int> $counts */
function keepsTheValueType(array $counts): void
{
    if (! ArrayUtil::hasOnlyStringKeys($counts)) {
        return;
    }

    assertType('array<string, int>', $counts);
}
