<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\FR\AddressingIdentifier;
use Override;

final class FrAddressingIdentifierType extends AbstractStringVoType
{
    public const string NAME = 'einv_fr_addressing_identifier';

    #[Override]
    protected function valueObjectClass(): string
    {
        return AddressingIdentifier::class;
    }
}
