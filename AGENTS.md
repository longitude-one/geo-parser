# Repository Guidelines

## Project Structure & Module Organization

This library parses geographic coordinate strings and requires PHP 8.4 or later;
CI tests PHP 8.4, 8.5, and 8.6. Code uses PSR-4: `LongitudeOne\GeoParser\` maps
to `lib/` . Public classes include `Lexer` , `Parser` , `Coordinate` , and
`Point` . The axis enum is `LongitudeOne\SpatialCore\Enum\AxisEnum` , provided by
`longitude-one/spatial-core` . Keep parser implementation details in
`lib/Internal/` and library exceptions in `lib/Exception/` .

`parse()` returns a scalar or numeric pair. `parseAsCoordinates()` returns a
`Coordinate` or `Point` ; an axis is present only when the input explicitly
contains `N` , `S` , `E` , or `W` .

Tests use the `LongitudeOne\GeoParser\Tests\` namespace, mapped to `tests/` .
Quality-tool configuration lives in `quality/` ; `phpunit.xml.dist` defines the
test suite and coverage output under `build/coverage/` . The repository no
longer provides a Docker environment.

## Build, Test, and Development Commands

- `composer test` runs PHPUnit without coverage. Use `composer coverage` and
  `composer coverage-check` for reports and the 99% coverage threshold.
- `composer quality` runs PHP-CS-Fixer in check mode, PHPStan at level 9, and
  PHPMD against code and tests.
- `composer cs-fix` applies the configured PHP-CS-Fixer rules.
- `composer update-tools` updates only the four isolated quality-tool
  environments; review lockfile changes carefully.

Install project dependencies with `composer install` . Quality tools have
separate Composer projects in `quality/php-cs-fixer/` , `quality/php-stan/` ,
and `quality/php-mess-detector/` ; run
`composer install --working-dir=<directory>` for each before running quality
checks. PHPMD requires `^3.0.0` and uses YAML rulesets through the `analyze`
command; dependency migrations must be assessed explicitly.

## Coding Style & Naming Conventions

Follow the PHP-CS-Fixer configuration exactly: Symfony-style formatting,
`declare(strict_types=1);` , and the standard project copyright header in every
PHP file. Use four spaces, typed properties and return types, and PSR-4
namespaces beginning with `LongitudeOne\GeoParser` .

Name classes in `PascalCase` , methods in `camelCase` , and test files as
`<Subject>Test.php` . Keep public API changes limited to documented supported
classes; other implementation classes are internal and may change.

## Testing Guidelines

Write PHPUnit tests with `PHPUnit\Framework\TestCase` ; use data providers for
coordinate-format matrices and boundary cases. Test `parse()` and
`parseAsCoordinates()` when changing parsing behavior; do not infer an axis
where no cardinal is present. Add a regression test for every bug fix, including
invalid syntax and geographic range failures when applicable. Run
`composer test` and `composer quality` before submitting changes.

## Commit & Pull Request Guidelines

Use Conventional Commits: `type(scope): description` , for example
`fix(parser): reject invalid cardinal pair` . Common types are `feat` , `fix` ,
`refactor` , `docs` , `security` , `quality` , `test` , `ci` , and `chore` . Keep
commits focused.

For a breaking change, add `!` before the colon, for example
`feat(parser)!: change coordinate parsing`, and describe the migration in a
`BREAKING CHANGE:` footer when additional detail is needed.

Pull requests should explain what changed and why, link the relevant issue when
available, and include tests that demonstrate fixes or new behavior. Update
documentation when public behavior or supported formats change.

`main` and `dev` are protected: do not push directly to them. Publish changes on
a working branch and open a pull request. Stay on the current working branch
unless the task requires switching branches.

The CI runs on pull requests, weekly and manually. Stable Doctrine Lexer is
tested on PHP 8.4–8.6; development branches are tested weekly. Markdown checks
are separate. A lightweight push workflow updates Codecov on main. See
CONTRIBUTING.md for the CI policy.

CI coverage uses `composer coverage-ci` and `phpunit.ci.xml` (Clover XML only).
Local `composer coverage` reports are unchanged. See `CONTRIBUTING.md` for
triggers,
cache policy and the aggregate `CI` check.
