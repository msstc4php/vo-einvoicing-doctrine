<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\FR\RoutingCode;
use Override;

final class FrRoutingCodeType extends AbstractStringVoType
{
    public const string NAME = 'einv_fr_routing_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return RoutingCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return RoutingCode::MAX_LENGTH;
    }
}
