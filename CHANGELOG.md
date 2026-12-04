# Changelog

## [0.1.0] - 2026-12-04

### Added

- 13 ORM and 13 ODM types, one per value object of `msstc4php/vo-einvoicing` ^0.1, named `einv_<snake_name>`,
  `einv_<cc>_<snake_name>` or `einv_peppol_<snake_name>` (the Peppol types are `PeppolSchemeCodeType` and
  `PeppolParticipantIdentifierType`). ORM columns are `VARCHAR(MAX_LENGTH)` of the value object; the canonical value is stored.
- `Orm\TypeRegistrar` and `Odm\TypeRegistrar` (`registerAll()`, `types()`).
- A contract test that fails when a public value object of vo-einvoicing has no type.
