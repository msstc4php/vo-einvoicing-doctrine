<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support;

use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\EInvoicing\DE\Geba;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\InvoiceTypeCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\PaymentMeansCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatCategoryCode;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatExemptionReasonCode;
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use MSSTC4PHP\ValueObject\EInvoicing\IT\CodiceDestinatario;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;

/**
 * Per type: the name, a canonical sample, the column length as a literal, a stored value that must be refused, and a
 * value at the longest stored form (its length in characters is the column length).
 */
final class Samples
{
    public const string BAD_STORED = 'zz9qq!';

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int, non-empty-string, StringConvertible}>
     */
    public static function strings(): iterable
    {
        yield 'participant_identifier' => ['einv_peppol_participant_identifier', ParticipantIdentifier::from('0088:1234567890128'), 135, self::BAD_STORED, ParticipantIdentifier::from('0088:' . \str_repeat('a', 130))];
        yield 'scheme_code' => ['einv_peppol_scheme_code', SchemeCode::from('0088'), 4, self::BAD_STORED, SchemeCode::from('0225')];
        yield 'electronic_address' => ['einv_electronic_address', ElectronicAddress::from('EM:buyer@example.com'), 259, self::BAD_STORED, ElectronicAddress::of('0088', \str_repeat('é', 254))];
        yield 'de leitweg_id' => ['einv_de_leitweg_id', LeitwegId::fromParts('991', '01234'), 46, self::BAD_STORED, LeitwegId::fromParts('123456789012', \str_repeat('A', 30))];
        yield 'de geba' => ['einv_de_geba', Geba::from('DE123456789'), 26, self::BAD_STORED, Geba::from('DE123456789-12345.ABCDEFGH')];
        yield 'it codice_destinatario' => ['einv_it_codice_destinatario', CodiceDestinatario::from('ABC123'), 7, self::BAD_STORED, CodiceDestinatario::from('ABCDEF1')];
        yield 'pl ksef_number' => ['einv_pl_ksef_number', KsefNumber::fromParts('1234567890', '20260101', 'abcdef123456'), 36, self::BAD_STORED, KsefNumber::from('1234567890-20260101-ABCDEF-123456-1A')];
        yield 'fr addressing_identifier' => ['einv_fr_addressing_identifier', AddressingIdentifier::from('123456789'), 130, self::BAD_STORED, AddressingIdentifier::from('123456789_' . \str_repeat('A', 120))];
        yield 'fr routing_code' => ['einv_fr_routing_code', RoutingCode::from('ROUTE-1'), 100, self::BAD_STORED, RoutingCode::from(\str_repeat('r', 100))];
        yield 'invoice_type_code' => ['einv_invoice_type_code', InvoiceTypeCode::from('380'), 3, self::BAD_STORED, InvoiceTypeCode::from('999')];
        yield 'payment_means_code' => ['einv_payment_means_code', PaymentMeansCode::from('58'), 3, self::BAD_STORED, PaymentMeansCode::from('ZZ9')];
        yield 'vat_category_code' => ['einv_vat_category_code', VatCategoryCode::from('S'), 2, self::BAD_STORED, VatCategoryCode::from('AE')];
        yield 'vat_exemption_reason_code' => ['einv_vat_exemption_reason_code', VatExemptionReasonCode::from('VATEX-EU-AE'), 64, self::BAD_STORED, VatExemptionReasonCode::from('VATEX-EU-' . \str_repeat('A', 55))];
    }

    /**
     * @return iterable<string, array{non-empty-string}>
     */
    public static function stringNames(): iterable
    {
        foreach (self::strings() as $label => [$name]) {
            yield $label => [$name];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function stringPairs(): iterable
    {
        foreach (self::strings() as $label => [$name, $vo]) {
            yield $label => [$name, $vo];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int}>
     */
    public static function stringLengths(): iterable
    {
        foreach (self::strings() as $label => [$name, , $length, , $longest]) {
            yield $label => [$name, $longest, $length];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, non-empty-string}>
     */
    public static function stringInvalids(): iterable
    {
        foreach (self::strings() as $label => [$name, , , $invalid]) {
            yield $label => [$name, $invalid];
        }
    }
}
