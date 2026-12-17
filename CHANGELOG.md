# Changelog

## [7.5.0](https://github.com/mll-lab/php-utils/compare/v7.4.0...v7.5.0) (2026-12-17)

### Features

* add ArrayUtil::hasOnlyStringKeys ([#110](https://github.com/mll-lab/php-utils/issues/110)) ([d06fccf](https://github.com/mll-lab/php-utils/commit/d06fccf541fadc4245bc5b99e653f9e12c50c619))

## [7.4.0](https://github.com/mll-lab/php-utils/compare/v7.3.0...v7.4.0) (2026-11-18)

### Features

* add AssertsIterableValues::assertIterablesHaveIdenticalValues ([#106](https://github.com/mll-lab/php-utils/issues/106)) ([c0f99b9](https://github.com/mll-lab/php-utils/commit/c0f99b988551ebba00da3f851804578752d0fc58))

## [7.3.0](https://github.com/mll-lab/php-utils/compare/v7.2.0...v7.3.0) (2026-11-13)

### Features

* add StringUtil::replaceLineBreaksWithSpaces ([#104](https://github.com/mll-lab/php-utils/issues/104)) ([3c605ad](https://github.com/mll-lab/php-utils/commit/3c605ad87020d868ab5f487ffd078dd1a5ee872f))

## [7.2.0](https://github.com/mll-lab/php-utils/compare/v7.1.0...v7.2.0) (2026-11-10)

### Features

* allow N alleles and missing ALT in VariantIdentifier ([#101](https://github.com/mll-lab/php-utils/issues/101)) ([bb0bbe3](https://github.com/mll-lab/php-utils/commit/bb0bbe3f18414f25d5cb6e59f3953de6cb78bd06))

## [7.1.0](https://github.com/mll-lab/php-utils/compare/v7.0.1...v7.1.0) (2026-11-09)

### Features

* add StringUtil::removeZeroWidthCharacters ([#103](https://github.com/mll-lab/php-utils/issues/103)) ([1a7f01a](https://github.com/mll-lab/php-utils/commit/1a7f01a9af5f06b45392e8e024673607e574cbce))

## [7.0.1](https://github.com/mll-lab/php-utils/compare/v7.0.0...v7.0.1) (2026-11-04)

### Bug Fixes

* parse multiline fields in CSVArray::toArray ([#100](https://github.com/mll-lab/php-utils/issues/100)) ([a211c1e](https://github.com/mll-lab/php-utils/commit/a211c1e98c52eeba06f9e6f30f6c244b0fb8fcc6))

## [7.0.0](https://github.com/mll-lab/php-utils/compare/v6.16.0...v7.0.0) (2026-10-15)

### ⚠ BREAKING CHANGES

* Requires `spaze/phpstan-disallowed-calls` ^4.4 (dropped ^2).
The `rules.neon` is only loaded on PHP 8.0+ anyway, where ^4.4 applies.

https://gitlab.mll/documentation/coding-guidelines/-/issues/313

Co-Authored-By: Claude Opus 4.6 <noreply@anthropic.com>

* fix(ci): remove spaze from PHP 8.0 CI to fix dependency resolution

spaze/phpstan-disallowed-calls ^4.4 requires phpstan ^1.12.6,
which conflicts with larastan 1.0.4 (phpstan <1.9) on PHP 8.0.

Co-Authored-By: Claude Opus 4.6 <noreply@anthropic.com>

* fix(ci): remove spaze from PHP 8.0 CI to fix dependency resolution

spaze/phpstan-disallowed-calls ^4.4 requires phpstan ^1.12.6,
which conflicts with larastan 1.0.4 (phpstan <1.9) on PHP 8.0.

Include rules.neon based on whether spaze is installed rather than
checking the PHP version, so it works regardless of which PHP versions
have spaze removed in CI.

Co-Authored-By: Claude Opus 4.6 <noreply@anthropic.com>

### Features

* ban `CarbonImmutable` via PHPStan ([#80](https://github.com/mll-lab/php-utils/issues/80)) ([8a1aafd](https://github.com/mll-lab/php-utils/commit/8a1aafd15142123a8cf5367a61705eb47082f204))

## [6.16.0](https://github.com/mll-lab/php-utils/compare/v6.15.0...v6.16.0) (2026-10-12)

### Features

* **illumina-sample-sheet:** require BCL Convert version and pipeline from the caller ([#96](https://github.com/mll-lab/php-utils/issues/96)) ([f3a4190](https://github.com/mll-lab/php-utils/commit/f3a41901988c269376bc34bbe291f8bab831edad))

## [6.15.0](https://github.com/mll-lab/php-utils/compare/v6.14.0...v6.15.0) (2026-09-14)

### Features

* **interop:** expose percent occupied of patterned flowcells ([#95](https://github.com/mll-lab/php-utils/issues/95)) ([e256f1d](https://github.com/mll-lab/php-utils/commit/e256f1dad1c8f13784fb0c306e194b1642f7e8ad))

## [6.14.0](https://github.com/mll-lab/php-utils/compare/v6.13.3...v6.14.0) (2026-08-18)

### Features

* **phpstan:** add MissingClosureReturnTypehintRule ([#94](https://github.com/mll-lab/php-utils/issues/94)) ([cb69248](https://github.com/mll-lab/php-utils/commit/cb69248f500b2d110640e8070a0e7bcf32844883))

## [6.13.3](https://github.com/mll-lab/php-utils/compare/v6.13.2...v6.13.3) (2026-08-13)

### Bug Fixes

* **interop:** round yield before casting to int ([#93](https://github.com/mll-lab/php-utils/issues/93)) ([454cd46](https://github.com/mll-lab/php-utils/commit/454cd46eb7e2f2d4ebd4d2195079cf22995b92ad))

## [6.13.2](https://github.com/mll-lab/php-utils/compare/v6.13.1...v6.13.2) (2026-07-07)

### Bug Fixes

* replace Codecov upload with GitHub Job Summary for coverage ([#91](https://github.com/mll-lab/php-utils/issues/91)) ([5ce81cf](https://github.com/mll-lab/php-utils/commit/5ce81cf94fc64386624cb228cc9043e5882f7d8e))

## [6.13.1](https://github.com/mll-lab/php-utils/compare/v6.13.0...v6.13.1) (2026-07-07)

### Bug Fixes

* ignore security advisories for legacy laravel/framework versions in dev matrix ([#92](https://github.com/mll-lab/php-utils/issues/92)) ([3517b7f](https://github.com/mll-lab/php-utils/commit/3517b7f8cde86f84f2bfe7a36a2137864e1d5791))

## [6.13.0](https://github.com/mll-lab/php-utils/compare/v6.12.0...v6.13.0) (2026-06-16)

### Features

* Prevent printing a column in BclConvertDataSection if no data exists ([#90](https://github.com/mll-lab/php-utils/issues/90)) ([2a09580](https://github.com/mll-lab/php-utils/commit/2a0958037673951d7e72b2007f947bc154985c9f))

## [6.12.0](https://github.com/mll-lab/php-utils/compare/v6.11.0...v6.12.0) (2026-05-29)

### Features

* Variant Identifier is a useful object. It contains already exis… ([#89](https://github.com/mll-lab/php-utils/issues/89)) ([32e08c5](https://github.com/mll-lab/php-utils/commit/32e08c567a59f87e4447929d17e81bcc7478b0ff))

## [6.11.0](https://github.com/mll-lab/php-utils/compare/v6.10.0...v6.11.0) (2026-05-20)

### Features

* allow float concentrations in AbsoluteQuantificationSample ([#88](https://github.com/mll-lab/php-utils/issues/88)) ([ebe0663](https://github.com/mll-lab/php-utils/commit/ebe0663f8968c77bdc29b436b5388c07dc203624))

## [6.10.0](https://github.com/mll-lab/php-utils/compare/v6.9.1...v6.10.0) (2026-04-30)

### Features

* Interop ([#87](https://github.com/mll-lab/php-utils/issues/87)) ([b06ce79](https://github.com/mll-lab/php-utils/commit/b06ce79572cb74985e70306d2189c4207ae7a49c))

## [6.9.1](https://github.com/mll-lab/php-utils/compare/v6.9.0...v6.9.1) (2026-04-27)

### Bug Fixes

* **phpstan:** resolve preg_match offset access errors ([dedee45](https://github.com/mll-lab/php-utils/commit/dedee4576e43946066c6b38bed065ba2eb4cfd91))

## [6.9.0](https://github.com/mll-lab/php-utils/compare/v6.8.0...v6.9.0) (2026-03-19)

### Features

* use NucleotidePosition value object, add 0-based coordinate conversion ([#85](https://github.com/mll-lab/php-utils/issues/85)) ([c4eb253](https://github.com/mll-lab/php-utils/commit/c4eb253f4ab0c07492e96a97aa1840586ecee1d0))

## [6.8.0](https://github.com/mll-lab/php-utils/compare/v6.7.0...v6.8.0) (2026-03-16)

### Features

* add MolarityConverter and TapeStation CompactRegionTable parser ([98a9600](https://github.com/mll-lab/php-utils/commit/98a96009b08e4b1037e55c323ae3b879d66cf000))

## [6.7.0](https://github.com/mll-lab/php-utils/compare/v6.6.1...v6.7.0) (2026-03-13)

### Features

* Use a software version for local used illumina sequencer ([#83](https://github.com/mll-lab/php-utils/issues/83)) ([bb4df9a](https://github.com/mll-lab/php-utils/commit/bb4df9a80b77d904c3df5a54ce33f196d47cf370))

## [6.6.1](https://github.com/mll-lab/php-utils/compare/v6.6.0...v6.6.1) (2026-03-12)

### Bug Fixes

* **IlluminaRunFolder:** strip A/B side prefix from flowcell segment ([#82](https://github.com/mll-lab/php-utils/issues/82)) ([ce8bbaf](https://github.com/mll-lab/php-utils/commit/ce8bbaf2b3025c287b1434de4641958327060a34))

## [6.6.0](https://github.com/mll-lab/php-utils/compare/v6.5.1...v6.6.0) (2026-03-12)

### Features

* add class SafeCast ([30ae56b](https://github.com/mll-lab/php-utils/commit/30ae56b43736581bf56fce21597aad91526881f6))

## [6.5.1](https://github.com/mll-lab/php-utils/compare/v6.5.0...v6.5.1) (2026-03-11)

### Bug Fixes

* extract flowcell ID, handle backslash paths, support 6-digit dates ([#81](https://github.com/mll-lab/php-utils/issues/81)) ([830068d](https://github.com/mll-lab/php-utils/commit/830068dc6d3b39616677eef2ce21407a2801b969))

## [6.5.0](https://github.com/mll-lab/php-utils/compare/v6.4.0...v6.5.0) (2026-03-11)

### Features

* Implement IlluminaRunFolder - We need to Parse the run folder to get sequencing run specific flowcell to identify run ([aed2772](https://github.com/mll-lab/php-utils/commit/aed27725848d09cd569d36e88e79bcb3a6ff2f05))

## [6.4.0](https://github.com/mll-lab/php-utils/compare/v6.3.0...v6.4.0) (2026-03-09)

### Features

* add MemoryMonitor utility ([f20f967](https://github.com/mll-lab/php-utils/commit/f20f9678505c8781de4ed7bb8af22aace7991fa9))

## [6.3.0](https://github.com/mll-lab/php-utils/compare/v6.2.0...v6.3.0) (2026-03-06)

### Features

* Add Drew sample sheet for FLT3-ITD-MRD ([#78](https://github.com/mll-lab/php-utils/issues/78)) ([8079378](https://github.com/mll-lab/php-utils/commit/8079378e91c4e6e2a08f66b037df7bbd3945b0f3))

## [6.2.0](https://github.com/mll-lab/php-utils/compare/v6.1.0...v6.2.0) (2026-03-04)

### Features

* Implement logic for Chromosome.php, GenomicPosition.php and GenomicRegion ([2d28bca](https://github.com/mll-lab/php-utils/commit/2d28bca2619ffe97c91f97c9cf9a7e52dbeac1ef))

## [6.1.0](https://github.com/mll-lab/php-utils/compare/v6.0.0...v6.1.0) (2026-03-02)

### Features

* Increase logic on Class DnaSequence.php by length and lowercase sequence input ([#75](https://github.com/mll-lab/php-utils/issues/75)) ([729a30c](https://github.com/mll-lab/php-utils/commit/729a30c0ae0cf5e7cc1c1113cf3725303923ff77))

## [6.0.0](https://github.com/mll-lab/php-utils/compare/v5.25.0...v6.0.0) (2026-02-27)

### ⚠ BREAKING CHANGES

* **release:** Illumina sample sheet V2 API was redesigned in the previous commit for NovaSeq X and cloud support
* **samplesheet:** Update Illumina sample sheets for NovaSeq X and cloud support (#72)

### Features

* **samplesheet:** Update Illumina sample sheets for NovaSeq X and cloud support ([#72](https://github.com/mll-lab/php-utils/issues/72)) ([b27d6f8](https://github.com/mll-lab/php-utils/commit/b27d6f86533f2f5cb71147786a12ac16929daa4f))

### Bug Fixes

* **release:** use conventionalcommits preset for semantic-release ([96519b7](https://github.com/mll-lab/php-utils/commit/96519b7b9b79e2d6a9cc40c07a20c34d919172e8))

# [5.25.0](https://github.com/mll-lab/php-utils/compare/v5.24.0...v5.25.0) (2026-02-23)


### Features

* Add CoordinateSystem::nonAdjacentPositions() ([76169d6](https://github.com/mll-lab/php-utils/commit/76169d67a68af85468265110c4cab297842b63a2))

# [5.24.0](https://github.com/mll-lab/php-utils/compare/v5.23.1...v5.24.0) (2026-01-28)


### Features

* Add PropertyNameIdToIDRule for class property naming ([deb7c56](https://github.com/mll-lab/php-utils/commit/deb7c56a4ea8f0adf3dc046637db76bfe4867fd7))

## [5.23.1](https://github.com/mll-lab/php-utils/compare/v5.23.0...v5.23.1) (2026-01-12)


### Bug Fixes

* **phpstan:** extend VariableNameIdToIDRule with additional false positives ([c4108db](https://github.com/mll-lab/php-utils/commit/c4108db7fd41a2acbf6b52d374827b6fb4287d67))

# [5.23.0](https://github.com/mll-lab/php-utils/compare/v5.22.0...v5.23.0) (2025-12-08)


### Features

* **phpstan:** add separate ID capitalization rules for variables, parameters, methods, and classes ([#64](https://github.com/mll-lab/php-utils/issues/64)) ([02b2f53](https://github.com/mll-lab/php-utils/commit/02b2f535882b8ccb10503a029487ddb485ae478e))

# [5.22.0](https://github.com/mll-lab/php-utils/compare/v5.21.0...v5.22.0) (2025-12-04)


### Features

* **phpstan:** add 'Idt' to VariableNameIdToIDRule false positives ([99b1d2d](https://github.com/mll-lab/php-utils/commit/99b1d2dd38c543fb61325198a8bfa0ed7b78e5ef))

# [5.21.0](https://github.com/mll-lab/php-utils/compare/v5.20.0...v5.21.0) (2025-12-02)


### Features

* add TryFromNameTrait for enum name lookup ([45e08c3](https://github.com/mll-lab/php-utils/commit/45e08c376e912c3ea64809d918b7e322911d6a5a))

# [5.20.0](https://github.com/mll-lab/php-utils/compare/v5.19.1...v5.20.0) (2025-09-25)


### Features

* QiaxcelImport allows to create an import file for a Qiaxcel device from Qiagen ([433eea3](https://github.com/mll-lab/php-utils/commit/433eea30de399662089681efa7da9a56f51c7f65))

## [5.19.1](https://github.com/mll-lab/php-utils/compare/v5.19.0...v5.19.1) (2025-08-22)

### Bug Fixes

* exclude irrelevant files from composer package ([beb08f3](https://github.com/mll-lab/php-utils/commit/beb08f371142d271536fac834c2c00a337c01cff))

## v5.19.0

### Added

- Add PHPStan-Rule `MLL\Utils\PHPStan\Rules\MissingClosureParameterTypehintRule.php`

## v5.18.0

### Added

- Support parsing Lightcycler Sample Sheets from XML-file https://github.com/mll-lab/php-utils/pull/56

## v5.17.0

### Added

- Support creating Lightcycler Sample Sheets for Absolute Quantification https://github.com/mll-lab/php-utils/pull/55
- Accept `iterable $data` in `CSVArray::toCSV` https://github.com/mll-lab/php-utils/pull/55

## v5.16.0

### Added

- Disallow `Carbon\Carbon::create()` via PHPStan rule

## v5.15.0

### Changed

- Update method signatures to use `CarbonInterface` in `MLL\Utils\BavarianHolidays` for better type flexibility

## v5.14.0

### Added

- Register rules as a PHPStan extension

### Deprecated

- Deprecate `NoAssignmentInIfRule`

## v5.13.0

### Added

- Support `illuminate/support` version 12
- Support `thecodingmachine/safe` version 3
- Add error identifiers to custom PHPStan rules

### Changed

- Refine PHPDoc types

## v5.12.1

### Fixed

- Update type annotations in namespace `MLL\Utils\Tecan` to use `array<int>` over `array<int, int>`

## v5.12.0

### Added

- Default missing columns to empty strings instead of throwing in `CSVArray::toArray`
- Ensure extensibility by using `new static` over `new self` everywhere

## v5.11.0

### Added

- Allow `int` parts in `StringUtil::joinNonEmpty`

## v5.10.0

### Added

- Support creating Lightcycler Sample Sheets for Relative Quantification

## v5.9.0

### Added

- Add class `MLL\Utils\Specification` for logical combinations of predicates

## v5.8.0

### Added

- Add PHPStan-Rule `MLL\Utils\PHPStan\Rules\ThrowableClassNameRule`

## v5.7.0

### Added

- Add PHPStan-Rule `MLL\Utils\PHPStan\Rules\VariableNameIdToIDRule`

## v5.6.0

### Added

- Improve code quality with automatic type declarations via Rector
- Improve code quality with automatic rector rules for PHPUnit

## v5.5.2

### Fixed

- Changed coordinate system for  `MLL\Utils\Tecan\Rack\MasterMixRack`

## v5.5.1

### Fixed

- Fix generic inference for `MLL\Utils\Microplate\Coordinates::fromPosition()`

## v5.5.0

### Added

- Add scalar `Column6`

## v5.4.0

### Added

- Add command `SetDiTiType` to tecan worklist

## v5.3.0

### Added

- Add methods `CoordinateSystem::equals()` and `Coordinates::equals()`
- Add coordinate system `CoordinateSystem6x8`
- Add method `CoordinateSystem::fromArray()`

## v5.2.0

### Added

- Add coordinate systems `CoordinateSystem4x3`, `CoordinateSystem8x6` and `CoordinateSystem12x8`

### Changed

- Deprecate coordinate systems `CoordinateSystem12Well`, `CoordinateSytem48Well` and `CoordinateSystem96Well`

## v5.1.0

### Added

- Racks are connected to a `CoordinateSystem`

## v5.0.0

### Added

- Add coordinate system `CoordinateSystem2x16`

### Changed

- Breaking Change: Renamed class `Column96Well` to `Column12`
- Breaking Change: Renamed class `Row96Well` to `Row8`

## v4.1.0

### Added

- Add generics to `BaseRack` and its children

## v4.0.0

### Added

- Add specific class for each `MLLLabWareRack`-type that includes a `positions`-Collection

### Changed

- Breaking Change: Delete class `MLLLabWareRack`
- Breaking Change: Delete class `CustomRack`
- Breaking Change: Add method `positionCount` to interface `Rack`
- Breaking Change: Limit the usage of `BarcodeLocation` to objects implementing `ScannedRack`

## v3.2.0

### Added

- Support `nesbot/carbon` 3

## v3.1.0

### Changed

- Add optional column `Project` to Illumina Sample Sheets (V2) for NovaSeq

## v3.0.0

### Changed

- All `OverrideCycle` total counts on `DataSection` must grow to the `ReadsSection` maximum value by adding the N-tag
- Throw when trying to use an empty `DataSection`
- Breaking Change: class `OverrideCycles` requires class `DataSection` to calculate the max cycles

### Fixed

- Use method `maxRead2Cycles` for calculating `$fillUpToMax` for `read2`, not `maxRead1Cycles`

## v2.2.0

### Added

- Add class `DnaSequence`

## v2.1.0

### Added

- Support creating Illumina Sample Sheets (V1) for NovaSeq

## v2.0.0

### Changed

- Generate the Reads-Sections dynamically from the OverrideCycles-part of the Samples-Section for Illumina NovaSeq Sample Sheets (V2)
- OverrideCycles on BclSample not nullable

## v1.14.0

### Added

- Support creating Illumina NovaSeq Sample Sheets (V2) for NovaSeqX

## v1.13.0

### Added

- Integrate `mll-lab/microplate` and `mll-lab/liquid-handling-robotics`
- Support Laravel 11

## v1.12.0

### Added

- Add `StringUtil::toUTF8()`

## v1.11.0

### Added

- Integrate `mll-lab/holidays`

## v1.10.0

### Added

- Allow custom line separator in `CSVArray::toCSV()`

## v1.9.0

### Added

- Add `StringUtil::joinNonEmpty()`

## v1.8.1

### Changed

- Exclude `NoAssignmentInIfRule` by default

## v1.8.0

### Added

- Add PHPStan extension with `NoAssignmentInIfRule`

## v1.7.0

### Added

- Add `QxManagerSampleSheet::toCsvString(...)`

## v1.6.1

### Fixed

- `CSVArray::toArray()` returns `array<int, array<string, string>>`

## v1.6.0

### Added

- Support `illuminate/support:^10`

## v1.5.0

### Added

- Support `thecodingmachine/safe:^2`

## v1.4.0

### Added

- Add `Number::clamp()`

## v1.3.0

### Added

- Add parameters `$enclosure` and `$escape` to `CSVArray::toArray`

## v1.2.0

### Added

- Support `illuminate/support` version 9

## v1.1.1

### Fixed

- Fix errors in `composer.lock`

## v1.1.0

### Added

- Add `CSVArray`

## v1.0.0

### Added

- Add `StringUtil`
