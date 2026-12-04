<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Integration;

use Composer\InstalledVersions;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Orm\EInvoice;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PeppolParticipantIdentifierType::class)]
#[CoversClass(PlKsefNumberType::class)]
#[CoversClass(DeLeitwegIdType::class)]
#[CoversClass(ElectronicAddressType::class)]
#[CoversClass(TypeRegistrar::class)]
final class OrmRoundTripTest extends TestCase
{
    private Connection $connection;

    private EntityManager $entityManager;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();

        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $config = new Configuration();
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Orm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/einv-proxies');
        $config->setProxyNamespace('EinvProxies');
        // ORM 3.3 (the lowest supported) has no native lazy objects and falls back to its own proxies.
        if (\version_compare(InstalledVersions::getVersion('doctrine/orm') ?? '0', '3.4.0', '>=')) {
            $config->enableNativeLazyObjects(true);
        }

        $this->entityManager = new EntityManager($this->connection, $config);
        new SchemaTool($this->entityManager)->createSchema([$this->entityManager->getClassMetadata(EInvoice::class)]);
    }

    public function testSchemaDeclaresTheColumnLengthsOfTheClasses(): void
    {
        $sql = \implode("\n", new SchemaTool($this->entityManager)->getCreateSchemaSql(
            [$this->entityManager->getClassMetadata(EInvoice::class)],
        ));

        self::assertStringContainsString('participant VARCHAR(135) NOT NULL', $sql);
        self::assertStringContainsString('ksef VARCHAR(36) DEFAULT NULL', $sql);
        self::assertStringContainsString('address VARCHAR(259) DEFAULT NULL', $sql);
    }

    public function testAParticipantGivenAsAUriIsStoredWithoutTheMetaScheme(): void
    {
        $this->entityManager->persist(new EInvoice(ParticipantIdentifier::from('iso6523-actorid-upis::0088:ABc')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $stored = $this->connection->fetchOne('SELECT participant FROM einvoice');
        $invoice = $this->entityManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertSame('0088:ABc', $stored);
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertSame('0088:ABc', (string) $invoice->participant);
        self::assertNull($invoice->ksef);
        self::assertNull($invoice->address);
    }

    public function testALowercaseLeitwegIdIsStoredCanonically(): void
    {
        $this->entityManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), null, null, LeitwegId::from('992-abc123-79')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        self::assertSame('992-ABC123-79', $this->connection->fetchOne('SELECT leitweg FROM einvoice'));
    }

    public function testAnElectronicAddressOfTheLongestFormSurvivesAFlushAndReload(): void
    {
        $address = ElectronicAddress::of('0088', \str_repeat('é', 254));
        $this->entityManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), null, $address));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $stored = $this->connection->fetchOne('SELECT address FROM einvoice');
        $invoice = $this->entityManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertIsString($stored);
        self::assertSame(259, \mb_strlen($stored));
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertNotNull($invoice->address);
        self::assertTrue($address->equals($invoice->address));
    }

    public function testAKsefNumberOfTheLegacyFormSurvivesAFlushAndReload(): void
    {
        $ksef = KsefNumber::from('1234567890-20260101-ABCDEF-123456-1A');
        $this->entityManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), $ksef));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $invoice = $this->entityManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertSame('1234567890-20260101-ABCDEF-123456-1A', $this->connection->fetchOne('SELECT ksef FROM einvoice'));
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertNotNull($invoice->ksef);
        self::assertTrue($ksef->equals($invoice->ksef));
    }
}
