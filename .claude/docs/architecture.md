# Architecture

Two independent branches, no shared code (`deptrac.yaml`: `Orm` and `Odm` have no rules, so neither may see the other;
`tools/check-autoload-isolation.php` and the CI jobs `orm-without-odm` / `odm-without-orm` prove it).

- `Orm\TypeRegistrar` / `Odm\TypeRegistrar`: `registerAll()` (idempotent) and `types()`; each lists the 13 types in the same order (the order is
  asserted by `EveryEInvoicingClassHasATypeTest`).
- Types: flat classes extending `vo-base-doctrine`'s `AbstractStringVoType`, with `NAME`, `valueObjectClass()` and
  `columnLength()` (= the class's `MAX_LENGTH`). 13 per branch.
