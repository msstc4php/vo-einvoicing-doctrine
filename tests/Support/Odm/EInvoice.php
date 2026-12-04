<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Odm;

use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Odm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;

#[ODM\Document(collection: 'einvoice')]
class EInvoice
{
    #[ODM\Id]
    public ?string $id = null;

    public function __construct(
        #[ODM\Field(type: PeppolParticipantIdentifierType::NAME)]
        public ParticipantIdentifier $participant,
        #[ODM\Field(type: PlKsefNumberType::NAME, nullable: true)]
        public ?KsefNumber $ksef = null,
        #[ODM\Field(type: ElectronicAddressType::NAME, nullable: true)]
        public ?ElectronicAddress $address = null,
        #[ODM\Field(type: DeLeitwegIdType::NAME, nullable: true)]
        public ?LeitwegId $leitweg = null,
    ) {
    }
}
