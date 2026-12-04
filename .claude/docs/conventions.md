# Conventions

- Type names `einv_<snake_name>`; classes are flat (`Orm\DeLeitwegIdType`).
- Tests carry the literal column length per type, so a changed `MAX_LENGTH` fails the type test.
- Type classes: national ones are country-prefixed (`DeLeitwegIdType`), En16931 ones are not
  (`ElectronicAddressType`), Peppol ones carry a `Peppol` prefix (`PeppolSchemeCodeType`, NAME `einv_peppol_scheme_code`,
  so it is not mistaken for an EAS scheme); the NAME is `einv_<snake>` / `einv_<cc>_<snake>`.
- `Samples::strings()` rows: `[name, canonical sample, literal length, BAD_STORED, value at the longest form]`; the
  length test checks `mb_strlen` of the longest form against the literal and `MAX_LENGTH`.
- The integration entity (`Support/{Orm,Odm}/EInvoice`) maps participant, KSeF, address and Leitweg ID.
