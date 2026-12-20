# Changelog

All notable changes to this project will be documented in this file. See [commit-and-tag-version](https://github.com/absolute-version/commit-and-tag-version) for commit guidelines.

## 5.0.0 (2026-12-19)

### ⚠ ⚠ BREAKING CHANGES — 5.0.0

* **dependencies:** migrate to spatial-core 2.x namespaces
* **dependencies:** migrate to spatial-core 2.x namespaces
* **dependencies:** require PHP 8.4 and upgrade to PHPUnit 13
* **dependencies:** require PHP 8.4 and upgrade to PHPUnit 13

### 🐛 Bug Fixes — 5.0.0

* **ci:** Pin phpmd to version 2.15 for CI stability ([ffc943c](https://github.com/longitude-one/geo-parser/commit/ffc943c05240d99a45e2119b4d2fa6700784db4b))
* update README installation example to use caret versioning and add version suffix in version context ([649e902](https://github.com/longitude-one/geo-parser/commit/649e90207873f8efb64094d6c2dfa1d56b844cda))

### 🛡️ Security Fixes — 5.0.0

* **PDepend:** force PDepend 3.1 to fix CWE-59 ([97e24b6](https://github.com/longitude-one/geo-parser/commit/97e24b6bdbd983131ca2c15b57a84563271754e9))

### ♻️ Refactoring — 5.0.0

* add methods in CoordinateParser and Lexer classes ([1331381](https://github.com/longitude-one/geo-parser/commit/1331381dcd40cad9f98ce907c37f63b050604cab))
* enhance README version updater to update documentation version and installation example ([3d56d7a](https://github.com/longitude-one/geo-parser/commit/3d56d7a72cee048fac167786f942ba0a0fe867d2))
* improve README version updater to handle installation example correctly ([da1fe10](https://github.com/longitude-one/geo-parser/commit/da1fe1052698da71065e5bd67fea420353389f37))
* reorganize quality tools and update configuration files ([3f6ea83](https://github.com/longitude-one/geo-parser/commit/3f6ea83f1fdd3c1209448d5255fe20dc936dbc87))
* update CI configuration, improve coverage reporting, and enhance quality tool commands ([d5669eb](https://github.com/longitude-one/geo-parser/commit/d5669eb3a88ececd29fe83a6653c390e8cf63586))

### 📚 Documentation — 5.0.0

* announce Geo Parser end of support ([401d67a](https://github.com/longitude-one/geo-parser/commit/401d67acd6de80725e7f3e15bdcc62ba9b0d87e9))
* clarify backward compatibility guarantees ([f152820](https://github.com/longitude-one/geo-parser/commit/f152820775bf1528753d4e94c5230ae129238233))
* clarify Geo Parser 5 security support ([f1cf8f7](https://github.com/longitude-one/geo-parser/commit/f1cf8f7d0570ffeb0bc1e3bfe8bbcea831fa7066))
* **commits:** document security and breaking change conventions ([ab77744](https://github.com/longitude-one/geo-parser/commit/ab77744c69021e63905818be0c53368ad21afac2))
* enhance PHPDoc comments across multiple files for improved clarity ([7f069f6](https://github.com/longitude-one/geo-parser/commit/7f069f6a485216997b963dac0bd657d2995b591d))
* update CONTRIBUTING.md and add README files for quality tools and tests ([6725911](https://github.com/longitude-one/geo-parser/commit/6725911fec639c576d7a7e9551fba8decb87f65d))

### 👷 CI/CD — 5.0.0

* add ext-dom dependency for CI workflows and composer ([fc2b594](https://github.com/longitude-one/geo-parser/commit/fc2b594755c3c01eabb9acd678b4ecc479032301))
* add scheduled cron job for weekly CI runs ([a6b745b](https://github.com/longitude-one/geo-parser/commit/a6b745b2c4d582f3e2c76cadd344a3c9a90d0780))
* align quality checks with PHPMD 3 migration ([c70c999](https://github.com/longitude-one/geo-parser/commit/c70c999c2fe6c8f34bfa744b66dffb6400e64275))
* **dependencies:** test minimum supported versions ([fdb51ad](https://github.com/longitude-one/geo-parser/commit/fdb51ad5ecd8a3f1b95dd7bbf67780a394fa18dd))
* run checks only for pull requests ([bee9903](https://github.com/longitude-one/geo-parser/commit/bee990330c91414d6563ab4a669489f04d5a3076))
* update CI configuration, add phpunit.ci.xml for coverage, and enhance documentation ([c83facc](https://github.com/longitude-one/geo-parser/commit/c83facc579a803f2788d71bd528dce3f1acaf286))

### 🔧 Maintenance — 5.0.0

* **dependencies:** migrate to spatial-core 2.x namespaces ([5170b6a](https://github.com/longitude-one/geo-parser/commit/5170b6a20515802b46473d9499bf0123ebe74b6c))
* **dependencies:** migrate to spatial-core 2.x namespaces ([fd3f8fb](https://github.com/longitude-one/geo-parser/commit/fd3f8fb24e892e45def23e2b3e34c29e9ac07c38))
* **dependencies:** require PHP 8.4 and upgrade to PHPUnit 13 ([c9ebad7](https://github.com/longitude-one/geo-parser/commit/c9ebad724ecf6e4841e99920250d08b28806d1c9))
* **dependencies:** require PHP 8.4 and upgrade to PHPUnit 13 ([ffb623a](https://github.com/longitude-one/geo-parser/commit/ffb623ae666a0e9f57d4bf5678d6ab7c6cdde232))
* **php:** adopt PHP 8.4 constructor syntax ([b39a2a5](https://github.com/longitude-one/geo-parser/commit/b39a2a5a3e33f112527a177ea16a8a93e50724ae))
* **quality:** add security release section ([561fbff](https://github.com/longitude-one/geo-parser/commit/561fbffcf6987256ec839b5b0441fcd4d34ba109))
* **release:** v4.1.1 🎉 ([c8e6ea9](https://github.com/longitude-one/geo-parser/commit/c8e6ea92d9a3a3d4c61f740caddb413682d54138))
* update changelog and documentation for version 4.1.0 ([cb50e18](https://github.com/longitude-one/geo-parser/commit/cb50e183feb05cfd3006ad77c852d4daaada5f05))
* update file headers to reflect project name and copyright information ([af9d9b9](https://github.com/longitude-one/geo-parser/commit/af9d9b997bb9addada2969ceeb771ffab0ab3151))
* update markdownlint configuration to include line length rule ([5a7c421](https://github.com/longitude-one/geo-parser/commit/5a7c4219896dfb993af6083332c01f065fd8fa2a))
* Upgrade lexer minimal version from 3.0.0 to 3.0.2 ([69d9c2e](https://github.com/longitude-one/geo-parser/commit/69d9c2e3afff3254b26912034d7be765d697af7a))

### 📊​ Quality tools — 5.0.0

* **PHP_CS:** integrate PHP_CodeSniffer for code quality checks and add configuration files ([3ddf05b](https://github.com/longitude-one/geo-parser/commit/3ddf05bbecb76881a93948ad2d6500305c160070))
* **PHP-CS-FIXER:** update PHP-CS-Fixer configuration ([e8976a7](https://github.com/longitude-one/geo-parser/commit/e8976a7419e16fdaf4c20ca84e4f76ba59573cd5))
* **PHP-Stan:** Update phpstan dependencies and clean up configuration files ([2328fe0](https://github.com/longitude-one/geo-parser/commit/2328fe07fd967d515a36b610b42cb55923bf5d1d))
* **PHPMD:** remove legacy codeclimate-ruleset configuration ([9cbf407](https://github.com/longitude-one/geo-parser/commit/9cbf407fd3cc1adec76873d6e264cbbfeb02fce7))
* **PHPMD:** update rulesets in PHPMD configuration for improved code quality checks ([0d9756d](https://github.com/longitude-one/geo-parser/commit/0d9756ded34d54db8602f090e70e53b3c3466553))
* update .gitattributes to refine export-ignore rules and improve file handling ([365f95f](https://github.com/longitude-one/geo-parser/commit/365f95f8ea8a8849eff91a43b47833a0eb335054))
* update historical examples in dataSourceBad for clarity and maintainability ([afe7e41](https://github.com/longitude-one/geo-parser/commit/afe7e414d122f51ca47f4d588fe1cc711a898e4a))
* upgrade PHPMD configuration and rulesets ([37c99c8](https://github.com/longitude-one/geo-parser/commit/37c99c88e5a47fcad0cf85254b82bab255c186b4))

## 4.1.2 (2026-12-20)

Packagist conflict fixed.

## 4.1.1 (2026-12-16)

### 🐛 Bug Fixes — 4.1.1

* **ci:** Pin phpmd to version 2.15 for CI stability ([ffc943c](https://github.com/longitude-one/geo-parser/commit/ffc943c05240d99a45e2119b4d2fa6700784db4b))
* update README installation example to use caret versioning and add version suffix in version context ([649e902](https://github.com/longitude-one/geo-parser/commit/649e90207873f8efb64094d6c2dfa1d56b844cda))

### ♻️ Refactoring — 4.1.1

* add methods in CoordinateParser and Lexer classes ([1331381](https://github.com/longitude-one/geo-parser/commit/1331381dcd40cad9f98ce907c37f63b050604cab))
* enhance README version updater to update documentation version and installation example ([3d56d7a](https://github.com/longitude-one/geo-parser/commit/3d56d7a72cee048fac167786f942ba0a0fe867d2))
* improve README version updater to handle installation example correctly ([da1fe10](https://github.com/longitude-one/geo-parser/commit/da1fe1052698da71065e5bd67fea420353389f37))
* reorganize quality tools and update configuration files ([3f6ea83](https://github.com/longitude-one/geo-parser/commit/3f6ea83f1fdd3c1209448d5255fe20dc936dbc87))
* update CI configuration, improve coverage reporting, and enhance quality tool commands ([d5669eb](https://github.com/longitude-one/geo-parser/commit/d5669eb3a88ececd29fe83a6653c390e8cf63586))

### 📚 Documentation — 4.1.1

* enhance PHPDoc comments across multiple files for improved clarity ([7f069f6](https://github.com/longitude-one/geo-parser/commit/7f069f6a485216997b963dac0bd657d2995b591d))
* update CONTRIBUTING.md and add README files for quality tools and tests ([6725911](https://github.com/longitude-one/geo-parser/commit/6725911fec639c576d7a7e9551fba8decb87f65d))

### 👷 CI/CD — 4.1.1

* add ext-dom dependency for CI workflows and composer ([fc2b594](https://github.com/longitude-one/geo-parser/commit/fc2b594755c3c01eabb9acd678b4ecc479032301))
* add scheduled cron job for weekly CI runs ([a6b745b](https://github.com/longitude-one/geo-parser/commit/a6b745b2c4d582f3e2c76cadd344a3c9a90d0780))
* align quality checks with PHPMD 3 migration ([c70c999](https://github.com/longitude-one/geo-parser/commit/c70c999c2fe6c8f34bfa744b66dffb6400e64275))
* run checks only for pull requests ([bee9903](https://github.com/longitude-one/geo-parser/commit/bee990330c91414d6563ab4a669489f04d5a3076))
* update CI configuration, add phpunit.ci.xml for coverage, and enhance documentation ([c83facc](https://github.com/longitude-one/geo-parser/commit/c83facc579a803f2788d71bd528dce3f1acaf286))

### 🔧 Maintenance — 4.1.1

* update changelog and documentation for version 4.1.0 ([cb50e18](https://github.com/longitude-one/geo-parser/commit/cb50e183feb05cfd3006ad77c852d4daaada5f05))
* update file headers to reflect project name and copyright information ([af9d9b9](https://github.com/longitude-one/geo-parser/commit/af9d9b997bb9addada2969ceeb771ffab0ab3151))
* update markdownlint configuration to include line length rule ([5a7c421](https://github.com/longitude-one/geo-parser/commit/5a7c4219896dfb993af6083332c01f065fd8fa2a))

### 📊​ Quality tools — 4.1.1

* **PHP_CS:** integrate PHP_CodeSniffer for code quality checks and add configuration files ([3ddf05b](https://github.com/longitude-one/geo-parser/commit/3ddf05bbecb76881a93948ad2d6500305c160070))
* **PHP-CS-FIXER:** update PHP-CS-Fixer configuration ([e8976a7](https://github.com/longitude-one/geo-parser/commit/e8976a7419e16fdaf4c20ca84e4f76ba59573cd5))
* **PHP-Stan:** Update phpstan dependencies and clean up configuration files ([2328fe0](https://github.com/longitude-one/geo-parser/commit/2328fe07fd967d515a36b610b42cb55923bf5d1d))
* **PHPMD:** remove legacy codeclimate-ruleset configuration ([9cbf407](https://github.com/longitude-one/geo-parser/commit/9cbf407fd3cc1adec76873d6e264cbbfeb02fce7))
* **PHPMD:** update rulesets in PHPMD configuration for improved code quality checks ([0d9756d](https://github.com/longitude-one/geo-parser/commit/0d9756ded34d54db8602f090e70e53b3c3466553))
* update .gitattributes to refine export-ignore rules and improve file handling ([365f95f](https://github.com/longitude-one/geo-parser/commit/365f95f8ea8a8849eff91a43b47833a0eb335054))
* update historical examples in dataSourceBad for clarity and maintainability ([afe7e41](https://github.com/longitude-one/geo-parser/commit/afe7e414d122f51ca47f4d588fe1cc711a898e4a))
* upgrade PHPMD configuration and rulesets ([37c99c8](https://github.com/longitude-one/geo-parser/commit/37c99c88e5a47fcad0cf85254b82bab255c186b4))

## [4.1.0](https://github.com/longitude-one/geo-parser/compare/4.0.0...4.1.0) (2026-09-12)

### ✨ New Features — 4.1.0

* **parser:** Support numeric signs with cardinal directions and add tests for
  validation
  ([d157150](https://github.com/longitude-one/geo-parser/commit/d15715091475f9c5d44dcfbe40bad2dca914473c))

### ♻️ Refactoring — 4.1.0

* Simplify token matching logic and enhance test coverage for malformed input
  ([8014cfb](https://github.com/longitude-one/geo-parser/commit/8014cfb265694059bc3abf2fe40811146114457b))

### 🔧 Maintenance — 4.1.0

* Enhance exception handling with DiagnosticValueFormatter for untrusted values
  ([54b0d91](https://github.com/longitude-one/geo-parser/commit/54b0d912ef4bb6748821562901fe19bfb86f0a52))
* Migration from deprecated psr-0 to psr-4
  ([fb7d950](https://github.com/longitude-one/geo-parser/commit/fb7d95084abfc0d2825c38f22a07cf27b2bc4f84))
* Remove docker files and configuration
  ([2451ab9](https://github.com/longitude-one/geo-parser/commit/2451ab94c6c630edbb4e930345b832ed3146bc20))
* Update Ko-fi username in FUNDING.yml
  ([02942b0](https://github.com/longitude-one/geo-parser/commit/02942b05e9992ee6bb3f973ba4f69c57b0cb5744))

## [4.0.0](https://github.com/longitude-one/geo-parser/compare/3.0.4...4.0.0) (2026-08-30)

### ⚠ BREAKING CHANGES — 4.0.0

* Namespace LongitudeOne/Geo/String renamed to LongitudeOne/GeoParser
* PHP8.1 and 8.2 no more supported
* **Parser:** Native integer and float inputs are now returned unchanged
  instead of being normalized by the lexer. This preserves their values and
  types but may affect callers that rely on implicit conversion or parser
  validation.

### ✨ New Features — 4.0.0

* Add strict types declaration to all files
  ([7be229c](https://github.com/longitude-one/geo-parser/commit/7be229c359041d3f8c10956341859d338714daa2))
* Add unit tests for Angle, Cardinal, Parser, and TokenStream classes
  ([9493d6a](https://github.com/longitude-one/geo-parser/commit/9493d6a85777469583b43dfd58abcb54211e9c1d))
* Introduce Coordinate and Point classes for geographic coordinates handling
  ([7dd1e45](https://github.com/longitude-one/geo-parser/commit/7dd1e454d1cdfced0f1c4a5467b466b3b7b7093c))
* Introduce LogicException for handling logic errors in the GeoParser
  ([2dc0057](https://github.com/longitude-one/geo-parser/commit/2dc005757707a0e2f669c7a99396d157f8455283))
* **Parser:** Return native numeric inputs directly.
  ([7c7c04f](https://github.com/longitude-one/geo-parser/commit/7c7c04ffb5f728772378b1e5a0155afb67f96a50))
* Refactor Parser class to streamline input handling and parsing logic
  ([947a5b1](https://github.com/longitude-one/geo-parser/commit/947a5b154780c305ccce99a92c290e4df03a395e))

### 🐛 Bug Fixes — 4.0.0

* Add input validation in Parser constructor and corresponding test
  ([8e7b08d](https://github.com/longitude-one/geo-parser/commit/8e7b08d8623d2ef79e0392e87a6700464121ea4a))

### ♻️ Refactoring — 4.0.0

* Enhance symbol matching logic and coordinate handling in Parser class
  ([97a9d2a](https://github.com/longitude-one/geo-parser/commit/97a9d2a7504aa5e43c1a604abb662421a8413a12))
* Improve handling of space-separated coordinate pairs in Parser class
  ([854d1a3](https://github.com/longitude-one/geo-parser/commit/854d1a39a1ad128ba8c98242cb05c20d7122617e))
* Namespace renamed to LongitudeOne/GeoParser
  ([#28](https://github.com/longitude-one/geo-parser/issues/28))
  ([d1437b7](https://github.com/longitude-one/geo-parser/commit/d1437b75638b9fec607791cdba41d064fc3c12f9))
* Simplify symbol matching logic in Parser class
  ([e462dbf](https://github.com/longitude-one/geo-parser/commit/e462dbf2ce15d46875962bb933bea34be50c10a2))
* Streamline cardinal direction handling in Parser class
  ([6bf081f](https://github.com/longitude-one/geo-parser/commit/6bf081fc9ffcbb44b4f2f00fda86606bab0c19f2))
* Update minutes and seconds methods to return float values and normalize
  fractions
  ([e324539](https://github.com/longitude-one/geo-parser/commit/e324539e24bdee12a708923a3d83857abc10d137))

### 📚 Documentation — 4.0.0

* Update contributing guidelines and enhance quality tool commands
  ([2669781](https://github.com/longitude-one/geo-parser/commit/26697813064f30ccd48ccd19f5fc000771a85a5a))

### 🌳 Environmental Impact — 4.0.0

* **ci:** Reduce cache storage
  ([cc0beeb](https://github.com/longitude-one/geo-parser/commit/cc0beeb0ead79dc12e7c6f63ea6febd2ebdde4a9))

### 👷 CI/CD — 4.0.0

* correct composer cache directory command in CI workflow
  ([cf8e898](https://github.com/longitude-one/geo-parser/commit/cf8e8983b31a34d837fb8d42523c1f1972a27781))
* update CI workflow to conditionally run full CI based on open pull requests
  ([689d8ff](https://github.com/longitude-one/geo-parser/commit/689d8ff7a35ec6dd4a2306ca5f7ceedfa6b6187a))
* update composer require command to use caret versioning for lexer dependency
  ([926c401](https://github.com/longitude-one/geo-parser/commit/926c401c3c08b8c747de1f09f8d03f8c60cbf533))
* update output setting for Composer cache directory in CI workflow
  ([ff61117](https://github.com/longitude-one/geo-parser/commit/ff611174c96bff738cc1c0c440a3a0639e00f26e))

### 🔧 Maintenance — 4.0.0

* add a script to use php-xs-fixer
  ([c7414cb](https://github.com/longitude-one/geo-parser/commit/c7414cbf0490532bca87be5b791897c427045d61))
* **release:** v4.0.0-RC.0 🎉
  ([53d12d1](https://github.com/longitude-one/geo-parser/commit/53d12d1cdca4a7692468ae3cf611de153529fdbe))
* **release:** v4.0.0-RC.1 🎉
  ([1f70132](https://github.com/longitude-one/geo-parser/commit/1f70132516c1f0cdd86e7edee23d411fb2be8921))
* update headers
  ([67c68c4](https://github.com/longitude-one/geo-parser/commit/67c68c46230cca0cff5d73423a12fd3faf00f19f))
* Update PHP version requirement to ^8.3 and adjust doctrine/lexer dependency
  ([86be558](https://github.com/longitude-one/geo-parser/commit/86be558dfe6de2ac2eecc3f112562101aaeaaeec))

### 📊​ Quality tools — 4.0.0

* Clean up PHPStan baseline by removing outdated ignore errors
  ([d80aa7b](https://github.com/longitude-one/geo-parser/commit/d80aa7ba312831f8949ad1e5fd397fc1c77a6472))
* exclude TooManyPublicMethods rule in code size checks for tests
  ([8b03143](https://github.com/longitude-one/geo-parser/commit/8b031433ed6b566618127f897a92e7f0163f162d))
* Update PHP CS Fixer rules to include case statements in ordered class
  elements
  ([c4544d7](https://github.com/longitude-one/geo-parser/commit/c4544d77f0824e736655411789ed30beca6f7329))
* update project metadata in php-cs-fixer configuration file
  ([190e316](https://github.com/longitude-one/geo-parser/commit/190e3167b0e17c49af9d33fe73ef3bfcb1e40b3b))

### 📗​ PHPUnit tests — 4.0.0

* add regression tests for fractional coordinate components in FloatTest
  ([499eba9](https://github.com/longitude-one/geo-parser/commit/499eba91f978243d787c6ab060f7f0d7d556da43))
* PHPUnit version upgraded
  ([ffa9cf1](https://github.com/longitude-one/geo-parser/commit/ffa9cf185002548404d27e833bbe6fc7fdaa8d64))

## [3.0.4](https://github.com/longitude-one/geo-parser/compare/3.0.3...3.0.4) (2026-08-07)

### 🐛 Bug Fixes — 3.0.4

* **Lexer: restore integer conversion for normalized decimal values
  ([1f29090](https://github.com/longitude-one/geo-parser/commit/1f2909041443d40dd167ae4676e3aaee67199edd))

### 👷 CI/CD — 3.0.4

* Action cache upgraded to v6
  ([3f971c9](https://github.com/longitude-one/geo-parser/commit/3f971c9c8010f93494c5ec3f87273804f52fe744))
* Remove deprecations on nodejs
  ([d3b9ab5](https://github.com/longitude-one/geo-parser/commit/d3b9ab53605e99a26e7d4221dd9ba6b8c569f426))

## [3.0.3](https://github.com/longitude-one/geo-parser/compare/3.0.2...3.0.3) (2026-08-07)

### 📚 Documentation — 3.0.3

* Update changelog and improve documentation clarity
  ([012ed02](https://github.com/longitude-one/geo-parser/commit/012ed02664cd64f4e850e02f2789cb2439a0bc1e))

### 👷 CI/CD — 3.0.3

* Add '4-x-dev' branch to CI workflow triggers
  ([303b3ca](https://github.com/longitude-one/geo-parser/commit/303b3ca79d6c8d70d5beb00eea944643f57300fc))

## [3.0.2](https://github.com/longitude-one/geo-parser/compare/3.0.1...3.0.2) (2026-08-06)

### 🐛 Bug Fixes — 3.0.2

* Fix quality errors found by the upgraded PHPStan
  ([088841e](https://github.com/longitude-one/geo-parser/commit/088841e8c8936745bd882a10d81de31716fd9d82))
* Sanitize exception message values to prevent inflated-message injection
  ([f97a790](https://github.com/longitude-one/geo-parser/commit/f97a790908e13f0255df8253e36d0b2eef140b84))

### 📚 Documentation — 3.0.2

* Report Lexer compatibility and test coverage
  ([4706459](https://github.com/longitude-one/geo-parser/commit/47064594c8a744ccf042761718faff026c47f4c2))
* Mention the Lexer version
  ([c28e46c](https://github.com/longitude-one/geo-parser/commit/c28e46c4a8d2d6bdc4f69ce024cd067760bc66ca))
* Add Markdown linting
  ([94deaea](https://github.com/longitude-one/geo-parser/commit/94deaead9e5fe0dde280937adfdaca5c80ec0ff0))
* Add a roadmap
  ([6ab4aab](https://github.com/longitude-one/geo-parser/commit/6ab4aaba892240d96f4e04464fbc1c8ee7bc14bc))

### 🌳 Environmental Impact — 3.0.2

* Decrease package size
  ([a2e912b](https://github.com/longitude-one/geo-parser/commit/a2e912b8e566e3ad38b4dac4255ed83494664f09))

### 👷 CI/CD — 3.0.2

* Add tests with the next major Lexer version
  ([c9a8678](https://github.com/longitude-one/geo-parser/commit/c9a86783421d6523d1b403e6bdcf56fc7f20efbb))
* Migrate from Coveralls to Codecov
  ([1a3923a](https://github.com/longitude-one/geo-parser/commit/1a3923abe4b71aed12b9db0508b17c61e31e7adf))

### 🔧 Maintenance — 3.0.2

* Add a missing emoji
  ([52b899e](https://github.com/longitude-one/geo-parser/commit/52b899e8e13d76db61eb11d748e8014114f7c595))
* Create Composer script shortcuts
  ([5e25b49](https://github.com/longitude-one/geo-parser/commit/5e25b493510c1d2151c3c17e91f63767f9fa47b7))
* Optimize Dockerfile installation of quality tools
  ([e5e9ef1](https://github.com/longitude-one/geo-parser/commit/e5e9ef1576a9a5a1f4716b8a1d38062550c7a406))
* Update headers
  ([e18454a](https://github.com/longitude-one/geo-parser/commit/e18454a9ac8611b96b55710f6671c1714e4ebf3f))

### 📊​ Quality tools — 3.0.2

* Add commit-and-tag-version
  ([e48e43b](https://github.com/longitude-one/geo-parser/commit/e48e43b5f0cf3b793dfb74ed520af0a8594d041c))
* Upgrade PHPStan
  ([83cf636](https://github.com/longitude-one/geo-parser/commit/83cf6367ff466bac2cfb08164c2b821fc495931c))
* Update the PHPMD ruleset name and maximum permitted method length
  ([85accad](https://github.com/longitude-one/geo-parser/commit/85accadd750b529dd709d5eacadb7240f1b2c773))

### 📗​ PHPUnit tests — 3.0.2

* Add a security test
  ([95fe6e8](https://github.com/longitude-one/geo-parser/commit/95fe6e827f256c343ffa98cc63323c2737ec51eb))

## Version 3.0.1

### Fix — 3.0.1

* Fix "geo-parser miss some out-of-ranges"
  [#22](https://github.com/longitude-one/geo-parser/issues/22)

## Version 3.0.0

### Added — 3.0.0

* Docker support for development and testing.

### Changed — 3.0.0

* Namespaces are now PSR-4 compliant.
* Namespaces are now `LongitudeOne\Geo\String` and
  `LongitudeOne\Geo\String\Exception` .
* Updated README.md to reflect new namespaces.

### Removed — 3.0.0

* Support for PHP 5.*, 7.1, 7.2, 7.3.

## [2.2.1] - 2019-08-07

### Changed — 2.2.1

* Fix compatibility with doctrine/lexer 1.1.0. PR
  [#18](https://github.com/creof/geo-parser/pull/18) by
  [bcremer](https://github.com/bcremer) .

## [2.2.0] - 2019-08-06

### Added — 2.2.0

* Support for PHP 7.1 through 7.3

### Removed — 2.2.0

* Support for PHP earlier than 7.1

## [2.1.0] - 2016-05-03

### Added — 2.1.0

* Support for numbers in scientific notation.

### Changed — 2.1.0

* Parser constructor no longer requires a value, enabling instance reuse.
* Lexer constructor no longer requires a value, enabling instance reuse.
* Tests now use Composer autoload.
* PHPUnit config XML now conforms to XSD.
* Documentation updated with new usage pattern.
* Move non-value comparison into if statement in Lexer::getType().
* Test case and test data cleanup.

### Removed — 2.1.0

* The TestInit class is no longer needed.

## [2.0.0] - 2015-11-18

### Added — 2.0.0

* Change base namespace to CrEOF\Geo\String to avoid class collision with other
  CrEOF packages.

## [1.0.1] - 2015-11-17

### Added — 1.0.1

* Exclude fingerprint for Code Climate fixme engine to ignore "Stub TODO.md
  file." in changelog.

### Changed — 1.0.1

* Removed code for unused conditions in Parser error methods.
* Removed case for token T_PERIOD in getType method of Lexer, it's not used in
  Parser.

## [1.0.0] - 2015-11-11

### Added — 1.0.0

* Change log file to chronicle changes.
* Dependency on SPL extension to composer.json since the package exceptions
  extend them.
* Stub TODO.md file.
* CONTRIBUTING.md file with guidelines.
* Travis CI config
* Code Climate config
* Add support for unicode prime and double prime.
* Tests for uncovered parser branches.

### Changed — 1.0.0

* Use string compare instead of regex for cardinal direction.
* Remove unneeded dependencies for PHPMD and PHPCS; Code Climate handles this.
* Match seconds symbol with symbol().
* Change property names in parser to more accurately indicate what they're for.
