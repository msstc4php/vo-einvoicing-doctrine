<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\IT\CodiceDestinatario;
use Override;

final class ItCodiceDestinatarioType extends AbstractStringVoType
{
    public const string NAME = 'einv_it_codice_destinatario';

    #[Override]
    protected function valueObjectClass(): string
    {
        return CodiceDestinatario::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return CodiceDestinatario::MAX_LENGTH;
    }
}
