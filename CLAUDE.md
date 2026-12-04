# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-einvoicing-doctrine`: Doctrine ORM and MongoDB ODM types for `msstc4php/vo-einvoicing`. Built on the
abstract types of `msstc4php/vo-base-doctrine`. PHP >= 8.4. No Symfony dependency; `Orm` and `Odm` never see each other
(`deptrac.yaml`). 13 types per branch, one per value object; 0.1.0 is not tagged yet.

## Common commands

Local install against the sibling checkouts (`../vo-base`, `../vo-base-doctrine`, `../vo-einvoicing`):
`COMPOSER=composer-local.json composer update --ignore-platform-req=php`. In CI the install is `composer-ci.json`.
`composer-local.json` is gitignored: copy `composer-ci.json`, add path repositories for the three siblings and require
them as `dev-main as 1.3.0` (vo-base-doctrine), `dev-main as 1.4.0` (vo-base) and `dev-main as 0.1.0` (vo-einvoicing).

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection: `XDEBUG_MODE=coverage vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`.
- The ODM integration tests need MongoDB (`MONGODB_URI`, default `mongodb://127.0.0.1:27017`) and skip themselves
  otherwise.

Never commit `composer-local.json` or a lock file.

## Release order

Push and tag `vo-einvoicing` `v0.1.0` first. This bridge requires `^0.1` at stable minimum-stability, so CI resolves
only after that tag exists.

## Standard

Tool configuration is byte-identical to the `php84` templates of `msstc4symfony/bundle-standard` (`v4.2.0`); CI's
`templates` job enforces it. Do not edit `.php-cs-fixer.dist.php`, `rector.php`, `phpstan*.neon`, `phpunit.xml.dist`,
`infection.json5`, `Makefile` or `.gitignore` here. The hex layout of that standard does not apply.

## Adding a class of `vo-einvoicing`

Every non-abstract value object (not the enum `FR\AddressingMesh`) needs one ORM and one ODM type, named
`einv_<snake_name>` (`einv_<cc>_<snake_name>` for a national class), with a flat class (`Orm\DeLeitwegIdType`). `columnLength()` returns the class's `MAX_LENGTH`; `tests/Support/Samples.php` carries the length as a literal plus a value at the longest form.
Register the type in both `TypeRegistrar`s, bump the counts (13) in `TypeRegistrarTest` and `EveryEInvoicingClassHasATypeTest`, and add a `Samples` row; the discovery test fails until all are done. Type names and column lengths are frozen per major.
