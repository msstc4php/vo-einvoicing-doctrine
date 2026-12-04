<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\PaymentMeansCode;
use Override;

final class PaymentMeansCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_payment_means_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return PaymentMeansCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return PaymentMeansCode::MAX_LENGTH;
    }
}
