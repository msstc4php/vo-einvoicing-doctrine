<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatCategoryCode;
use Override;

final class VatCategoryCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_vat_category_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return VatCategoryCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return VatCategoryCode::MAX_LENGTH;
    }
}
