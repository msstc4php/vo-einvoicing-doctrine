<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\VatExemptionReasonCode;
use Override;

final class VatExemptionReasonCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_vat_exemption_reason_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return VatExemptionReasonCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return VatExemptionReasonCode::MAX_LENGTH;
    }
}
