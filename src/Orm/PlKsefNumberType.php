<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;
use Override;

final class PlKsefNumberType extends AbstractStringVoType
{
    public const string NAME = 'einv_pl_ksef_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return KsefNumber::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return KsefNumber::MAX_LENGTH;
    }
}
