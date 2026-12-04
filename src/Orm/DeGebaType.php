<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\DE\Geba;
use Override;

final class DeGebaType extends AbstractStringVoType
{
    public const string NAME = 'einv_de_geba';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Geba::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Geba::MAX_LENGTH;
    }
}
