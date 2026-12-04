<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}
