<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\SchemeCode;
use Override;

final class PeppolSchemeCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_peppol_scheme_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return SchemeCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return SchemeCode::MAX_LENGTH;
    }
}
