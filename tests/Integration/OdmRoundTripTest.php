<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Integration;

use Doctrine\ODM\MongoDB\Configuration;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\Driver\AttributeDriver;
use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoException;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Odm\EInvoice;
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
final class OdmRoundTripTest extends TestCase
{
    private const string DATABASE = 'vo_einvoicing_doctrine_test';

    private DocumentManager $documentManager;

    private Client $client;

    private bool $connected = false;

    #[Override]
    protected function setUp(): void
    {
        $uri = \getenv('MONGODB_URI');
        $server = $uri !== false && $uri !== '' ? $uri : 'mongodb://127.0.0.1:27017';
        $this->client = new Client($server, ['serverSelectionTimeoutMS' => 1000]);

        try {
            $this->client->selectDatabase('admin')->command(['ping' => 1]);
        } catch (MongoException) {
            self::markTestSkipped('MongoDB is not reachable; set MONGODB_URI to run the ODM integration test.');
        }

        $this->connected = true;
        TypeRegistrar::registerAll();
        $this->client->dropDatabase(self::DATABASE);

        $config = new Configuration();
        $config->setDefaultDB(self::DATABASE);
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Odm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/einv-proxies');
        $config->setProxyNamespace('EinvProxies');
        $config->setHydratorDir(\sys_get_temp_dir() . '/einv-hydrators');
        $config->setHydratorNamespace('EinvHydrators');
        $config->setAutoGenerateProxyClasses(Configuration::AUTOGENERATE_EVAL);
        $config->setAutoGenerateHydratorClasses(Configuration::AUTOGENERATE_EVAL);

        $this->documentManager = DocumentManager::create($this->client, $config);
    }

    #[Override]
    protected function tearDown(): void
    {
        if ($this->connected) {
            $this->client->dropDatabase(self::DATABASE);
        }
    }

    public function testAParticipantGivenAsAUriIsStoredWithoutTheMetaScheme(): void
    {
        $this->documentManager->persist(new EInvoice(ParticipantIdentifier::from('iso6523-actorid-upis::0088:ABc')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $invoice = $this->documentManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertSame('0088:ABc', $this->rawField('participant'));
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertSame('0088:ABc', (string) $invoice->participant);
        self::assertNull($invoice->ksef);
        self::assertNull($invoice->address);
    }

    public function testALowercaseLeitwegIdIsStoredCanonically(): void
    {
        $this->documentManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), null, null, LeitwegId::from('992-abc123-79')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        self::assertSame('992-ABC123-79', $this->rawField('leitweg'));
    }

    public function testAnElectronicAddressOfTheLongestFormSurvivesAFlushAndReload(): void
    {
        $address = ElectronicAddress::of('0088', \str_repeat('é', 254));
        $this->documentManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), null, $address));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $invoice = $this->documentManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertSame((string) $address, $this->rawField('address'));
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertNotNull($invoice->address);
        self::assertTrue($address->equals($invoice->address));
    }

    public function testAKsefNumberOfTheLegacyFormSurvivesAFlushAndReload(): void
    {
        $ksef = KsefNumber::from('1234567890-20260101-ABCDEF-123456-1A');
        $this->documentManager->persist(new EInvoice(ParticipantIdentifier::from('0088:1'), $ksef));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $invoice = $this->documentManager->getRepository(EInvoice::class)->findOneBy([]);

        self::assertSame('1234567890-20260101-ABCDEF-123456-1A', $this->rawField('ksef'));
        self::assertInstanceOf(EInvoice::class, $invoice);
        self::assertNotNull($invoice->ksef);
        self::assertTrue($ksef->equals($invoice->ksef));
    }

    private function rawField(string $field): string
    {
        $raw = $this->client->selectCollection(self::DATABASE, 'einvoice')->findOne([], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
        self::assertIsArray($raw);
        self::assertIsString($raw[$field]);

        return $raw[$field];
    }
}
