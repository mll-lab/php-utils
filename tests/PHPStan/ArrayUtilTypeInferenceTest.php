<?php declare(strict_types=1);

namespace MLL\Utils\Tests\PHPStan;

use Composer\InstalledVersions;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class ArrayUtilTypeInferenceTest extends TypeInferenceTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $phpstanVersion = InstalledVersions::getVersion('phpstan/phpstan');
        if ($phpstanVersion !== null && version_compare($phpstanVersion, '1.9', '<')) {
            self::markTestSkipped('@phpstan-assert-if-true needs PHPStan 1.9.');
        }
    }

    /** @return iterable<mixed> */
    public static function dataFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/data/array-util-has-only-string-keys.php');
    }

    /**
     * @dataProvider dataFileAsserts
     *
     * @param int|string ...$args
     */
    #[DataProvider('dataFileAsserts')]
    public function testFileAsserts(string $assertType, string $file, ...$args): void
    {
        $this->assertFileAsserts($assertType, $file, ...$args);
    }
}
