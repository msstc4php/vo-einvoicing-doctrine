<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use Doctrine\ODM\MongoDB\Types\Type;

/**
 * Registers every e-invoicing value-object type. Call once at bootstrap for bare Doctrine; under Symfony map {@see
 * types()} under the top-level `doctrine_mongodb.types` instead. Registration is idempotent, so it is safe in
 * long-running workers.
 */
final class TypeRegistrar
{
    /**
     * @var array<non-empty-string, class-string<Type>>
     */
    private const array TYPES = [
        PeppolParticipantIdentifierType::NAME => PeppolParticipantIdentifierType::class,
        PeppolSchemeCodeType::NAME => PeppolSchemeCodeType::class,
        ElectronicAddressType::NAME => ElectronicAddressType::class,
        DeLeitwegIdType::NAME => DeLeitwegIdType::class,
        DeGebaType::NAME => DeGebaType::class,
        ItCodiceDestinatarioType::NAME => ItCodiceDestinatarioType::class,
        PlKsefNumberType::NAME => PlKsefNumberType::class,
        FrAddressingIdentifierType::NAME => FrAddressingIdentifierType::class,
        FrRoutingCodeType::NAME => FrRoutingCodeType::class,
        InvoiceTypeCodeType::NAME => InvoiceTypeCodeType::class,
        PaymentMeansCodeType::NAME => PaymentMeansCodeType::class,
        VatCategoryCodeType::NAME => VatCategoryCodeType::class,
        VatExemptionReasonCodeType::NAME => VatExemptionReasonCodeType::class,
    ];

    public static function registerAll(): void
    {
        foreach (self::types() as $name => $class) {
            if (!Type::hasType($name)) {
                Type::addType($name, $class);
            }
        }
    }

    /**
     * @return array<non-empty-string, class-string<Type>>
     */
    public static function types(): array
    {
        return self::TYPES;
    }
}
