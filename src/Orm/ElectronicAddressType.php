<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use Override;

final class ElectronicAddressType extends AbstractStringVoType
{
    public const string NAME = 'einv_electronic_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return ElectronicAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return ElectronicAddress::MAX_LENGTH;
    }
}
