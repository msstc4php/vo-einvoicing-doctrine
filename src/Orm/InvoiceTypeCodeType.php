<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\InvoiceTypeCode;
use Override;

final class InvoiceTypeCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_invoice_type_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return InvoiceTypeCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return InvoiceTypeCode::MAX_LENGTH;
    }
}
