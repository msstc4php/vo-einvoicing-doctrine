<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}
