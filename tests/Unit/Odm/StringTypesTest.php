<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Unit\Odm;

use Doctrine\ODM\MongoDB\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\DeGebaType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\FrAddressingIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\FrRoutingCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\InvoiceTypeCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\ItCodiceDestinatarioType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PaymentMeansCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PeppolSchemeCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\VatCategoryCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\VatExemptionReasonCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\EInvoicing\Exception\InvalidEInvoicingIdentifierException;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PeppolParticipantIdentifierType::class)]
#[CoversClass(PeppolSchemeCodeType::class)]
#[CoversClass(ElectronicAddressType::class)]
#[CoversClass(DeLeitwegIdType::class)]
#[CoversClass(DeGebaType::class)]
#[CoversClass(ItCodiceDestinatarioType::class)]
#[CoversClass(PlKsefNumberType::class)]
#[CoversClass(FrAddressingIdentifierType::class)]
#[CoversClass(FrRoutingCodeType::class)]
#[CoversClass(InvoiceTypeCodeType::class)]
#[CoversClass(PaymentMeansCodeType::class)]
#[CoversClass(VatCategoryCodeType::class)]
#[CoversClass(VatExemptionReasonCodeType::class)]
#[UsesClass(TypeRegistrar::class)]
final class StringTypesTest extends TestCase
{
    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null));
        self::assertNull($type->convertToPHPValue(null));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid);
            self::fail('An invalid stored value was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertInstanceOf(InvalidEInvoicingIdentifierException::class, $exception);
            self::assertStringNotContainsString($invalid, $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRefusesAValueObjectOfAnotherClassOnWrite(string $name, StringConvertible $vo): void
    {
        $foreign = $vo instanceof SchemeCode ? ParticipantIdentifier::from('0088:1') : SchemeCode::from('0088');

        try {
            Type::getType($name)->convertToDatabaseValue($foreign);
            self::fail('A value object of another class was written.');
        } catch (InvalidArgumentException $exception) {
            self::assertSame(\sprintf('Expected %s, got %s.', $vo::class, $foreign::class), $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('0088');
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123);
    }
}
