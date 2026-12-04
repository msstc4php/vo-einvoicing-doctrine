<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return ParticipantIdentifier::MAX_LENGTH;
    }
}
