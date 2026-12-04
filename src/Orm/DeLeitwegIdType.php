<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use Override;

final class DeLeitwegIdType extends AbstractStringVoType
{
    public const string NAME = 'einv_de_leitweg_id';

    #[Override]
    protected function valueObjectClass(): string
    {
        return LeitwegId::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return LeitwegId::MAX_LENGTH;
    }
}
