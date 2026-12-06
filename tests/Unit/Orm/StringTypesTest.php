<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Unit\Orm;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\DeGebaType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\FrAddressingIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\FrRoutingCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\InvoiceTypeCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\ItCodiceDestinatarioType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PaymentMeansCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PeppolSchemeCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\VatCategoryCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\VatExemptionReasonCodeType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Sqlite;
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
    private AbstractPlatform $platform;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
        $this->platform = Sqlite::platform();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo, $this->platform);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored, $this->platform);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringLengths')]
    public function testColumnLengthIsTheCharacterLengthOfTheLongestForm(string $name, StringConvertible $vo, int $length): void
    {
        self::assertSame(
            \sprintf('VARCHAR(%d)', $length),
            Type::getType($name)->getSQLDeclaration([], $this->platform),
        );
        self::assertSame($length, \mb_strlen((string) $vo));
        self::assertSame($length, \constant($vo::class . '::MAX_LENGTH'));
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($type->convertToPHPValue(null, $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid, $this->platform);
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
            Type::getType($name)->convertToDatabaseValue($foreign, $this->platform);
            self::fail('A value object of another class was written.');
        } catch (InvalidArgumentException $exception) {
            self::assertSame(\sprintf('Expected %s, got %s.', $vo::class, $foreign::class), $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('0088', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123, $this->platform);
    }
}
