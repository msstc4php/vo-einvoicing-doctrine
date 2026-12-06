<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Unit\Contract;

use Doctrine\DBAL\Types\Type;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Sqlite;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Every ORM column follows the public `MAX_LENGTH` of its value object, the stored-value bound vo-einvoicing
 * freezes from 1.0: `VARCHAR(MAX_LENGTH)`.
 */
#[CoversNothing]
final class ColumnLengthsFollowTheLibraryBoundsTest extends TestCase
{
    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function types(): iterable
    {
        foreach (Samples::strings() as $label => [$name, $sample]) {
            yield $label => [$name, $sample];
        }
    }

    #[DataProvider('types')]
    public function testTheColumnIsTheMaxLengthOfTheValueObject(string $name, StringConvertible $sample): void
    {
        TypeRegistrar::registerAll();
        $platform = Sqlite::platform();
        $bound = \constant($sample::class . '::MAX_LENGTH');
        self::assertIsInt($bound);

        $expected = \sprintf('VARCHAR(%d)', $bound);

        self::assertSame($expected, Type::getType($name)->getSQLDeclaration([], $platform));
    }

    public function testEveryOrmTypeHasASample(): void
    {
        $sampled = [];
        foreach (Samples::strings() as [$name]) {
            $sampled[$name] = true;
        }

        self::assertEqualsCanonicalizing(\array_keys(TypeRegistrar::types()), \array_keys($sampled));
    }

    public function testTheElectronicAddressColumnCountsCharactersAndHoldsMultibyteIdentifiers(): void
    {
        $address = ElectronicAddress::of('0088', \str_repeat('é', 254));

        self::assertSame(259, \mb_strlen((string) $address));
        self::assertSame(ElectronicAddress::MAX_LENGTH, \mb_strlen((string) $address));
        self::assertGreaterThan(ElectronicAddress::MAX_LENGTH, \strlen((string) $address));
    }
}
