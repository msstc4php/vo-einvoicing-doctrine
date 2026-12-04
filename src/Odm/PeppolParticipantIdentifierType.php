<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use Override;

final class PeppolParticipantIdentifierType extends AbstractStringVoType
{
    public const string NAME = 'einv_peppol_participant_identifier';

    #[Override]
    protected function valueObjectClass(): string
    {
        return ParticipantIdentifier::class;
    }
}
