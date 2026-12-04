<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Unit\Odm;

use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\TypeRegistrar;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(TypeRegistrar::class)]
final class TypeRegistrarTest extends TestCase
{
    public function testNoTypeIsDeclaredBeforeTheValueObjectsExist(): void
    {
        TypeRegistrar::registerAll();

        self::assertSame([], TypeRegistrar::types());
    }
}
