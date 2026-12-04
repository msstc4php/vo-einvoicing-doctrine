# Known issues

- Release order: vo-einvoicing `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `composer-local.json` and lock files are gitignored; never commit them.
- `VatExemptionReasonCode::MAX_LENGTH` is 64 (a storage bound, not the 22-character longest VATEX code); the column
  follows it (`VARCHAR(64)`).
- `ElectronicAddress::MAX_LENGTH` (259) counts characters: 254 `é` is 508 bytes. SQLite does not enforce `VARCHAR(n)`,
  so `OrmRoundTripTest` proves the round trip; byte-sized `VARCHAR` platforms (Oracle, SQL Server) need character
  semantics.
- `KsefNumber::MAX_LENGTH` (36) is the legacy KSeF 1.0 form; the 2.0 form is 35 characters.
- ODM round trips (`OdmRoundTripTest`) skip without MongoDB; CI runs them against `mongo:7`.
