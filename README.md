# msstc4php/vo-einvoicing-doctrine

Doctrine ORM (DBAL) and MongoDB ODM types for [`msstc4php/vo-einvoicing`](https://github.com/msstc4php/vo-einvoicing), built on
[`msstc4php/vo-base-doctrine`](https://github.com/msstc4php/vo-base-doctrine). PHP >= 8.4, no Symfony dependency.

**Status: 0.x.** Names and lengths are drafted to freeze at 1.0; see [Backward compatibility](#backward-compatibility).

13 types per branch, one per value object of `vo-einvoicing` (Peppol, EN 16931, and the DE, FR, IT and PL national
identifiers). `FR\AddressingMesh` is an enum, not a value object, and gets no type.

## Install

```bash
composer require msstc4php/vo-einvoicing-doctrine:^0.1
```

Runtime requirements: `msstc4php/vo-einvoicing ^0.1`, `msstc4php/vo-base-doctrine ^1.3`; `doctrine/dbal` (ORM) or
`doctrine/mongodb-odm` (ODM) is yours.

## Usage

Bare Doctrine: call `Orm\TypeRegistrar::registerAll()` (or `Odm\TypeRegistrar::registerAll()`) once at bootstrap.
Symfony: map `TypeRegistrar::types()` under `doctrine.dbal.types` (ORM) or the top-level `doctrine_mongodb.types` (ODM).

```php
#[ORM\Column(type: 'einv_peppol_participant_identifier')]
private ParticipantIdentifier $participant;
```

## Type names and lengths

Every name is `einv_<snake_name>`, `einv_<cc>_<snake_name>` for a national class or `einv_peppol_<snake_name>` for a Peppol one; the type classes are flat
(`Orm\DeLeitwegIdType`, `Odm\PeppolParticipantIdentifierType`). The ORM column is `VARCHAR(n)`, `n` being the class's public
`MAX_LENGTH` (characters). The ODM field is a BSON string without a length.

`Peppol\ParticipantIdentifier` is stored case-preserving (`0088:ABc`) while its `equals()` ignores case, so a unique
index or a `WHERE participant = :p` treats case variants as different rows. Query and index on `LOWER(column)`, or store
a lower-cased copy beside it when uniqueness matters.

The canonical value is stored (`iso6523-actorid-upis::0088:ABc` is stored as `0088:ABc`, `992-abc123-79` as
`992-ABC123-79`); there are no codecs.

**Characters, not bytes.** `En16931\ElectronicAddress` takes any UTF-8 identifier, so 254 `é` are 508 bytes. Oracle sizes
`VARCHAR2(n)` in bytes by default and SQL Server `VARCHAR(n)` without a UTF-8 collation too, so such an address can
overflow the column (ORA-12899). Use character-length semantics (Oracle `NLS_LENGTH_SEMANTICS=CHAR`, SQL Server
`NVARCHAR` or a UTF-8 collation).

On write a type accepts only its own value-object class; a plain string or another class throws
`InvalidArgumentException`. A stored value that no longer parses throws the value object's own exception on read.

| Type name | Value object | Column length | Length derived from |
|---|---|---|---|
| `einv_peppol_participant_identifier` | `Peppol\ParticipantIdentifier` | 135 | `ParticipantIdentifier::MAX_LENGTH`, 4-digit scheme, `:`, up to 130 characters |
| `einv_peppol_scheme_code` | `Peppol\SchemeCode` | 4 | `SchemeCode::MAX_LENGTH`, 4 digits |
| `einv_electronic_address` | `En16931\ElectronicAddress` | 259 | `ElectronicAddress::MAX_LENGTH`, scheme, `:`, up to 254 characters of any script |
| `einv_de_leitweg_id` | `DE\LeitwegId` | 46 | `LeitwegId::MAX_LENGTH`, 12 + 1 + 30 + 1 + 2 |
| `einv_de_geba` | `DE\Geba` | 26 | `Geba::MAX_LENGTH`, 11 + 6 + 9 |
| `einv_it_codice_destinatario` | `IT\CodiceDestinatario` | 7 | `CodiceDestinatario::MAX_LENGTH`, 6 or 7 characters |
| `einv_pl_ksef_number` | `PL\KsefNumber` | 36 | `KsefNumber::MAX_LENGTH`, the KSeF 1.0 form (the 2.0 form has 35) |
| `einv_fr_addressing_identifier` | `FR\AddressingIdentifier` | 130 | `AddressingIdentifier::MAX_LENGTH`, SIREN, `_` and up to 120 characters |
| `einv_fr_routing_code` | `FR\RoutingCode` | 100 | `RoutingCode::MAX_LENGTH`, up to 100 characters |
| `einv_invoice_type_code` | `En16931\InvoiceTypeCode` | 3 | `InvoiceTypeCode::MAX_LENGTH`, up to 3 digits |
| `einv_payment_means_code` | `En16931\PaymentMeansCode` | 3 | `PaymentMeansCode::MAX_LENGTH`, up to 3 characters |
| `einv_vat_category_code` | `En16931\VatCategoryCode` | 2 | `VatCategoryCode::MAX_LENGTH`, up to 2 letters |
| `einv_vat_exemption_reason_code` | `En16931\VatExemptionReasonCode` | 64 | `VatExemptionReasonCode::MAX_LENGTH`, a storage bound above the longest VATEX code |

## Backward compatibility

0.x: names and lengths may still change. Drafted for 1.0: the type names (`einv_*`) and ORM column lengths freeze for
1.x, a minor release never changes the SQL declaration, and a type for a new vo-einvoicing class comes in a minor
release. vo-einvoicing never refuses in a minor a value an earlier release accepted, so stored rows keep hydrating.
