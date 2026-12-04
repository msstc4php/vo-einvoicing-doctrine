<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use Override;

final class SchemeCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_scheme_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return SchemeCode::class;
    }
}
