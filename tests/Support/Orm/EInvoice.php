<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Tests\Support\Orm;

use Doctrine\ORM\Mapping as ORM;
use MSSTC4PHP\ValueObject\EInvoicing\DE\LeitwegId;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\DeLeitwegIdType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\ElectronicAddressType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PeppolParticipantIdentifierType;
use MSSTC4PHP\ValueObject\EInvoicing\Doctrine\Orm\PlKsefNumberType;
use MSSTC4PHP\ValueObject\EInvoicing\En16931\ElectronicAddress;
use MSSTC4PHP\ValueObject\EInvoicing\Peppol\ParticipantIdentifier;
use MSSTC4PHP\ValueObject\EInvoicing\PL\KsefNumber;

#[ORM\Entity]
#[ORM\Table(name: 'einvoice')]
class EInvoice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column(type: PeppolParticipantIdentifierType::NAME)]
        public ParticipantIdentifier $participant,
        #[ORM\Column(type: PlKsefNumberType::NAME, nullable: true)]
        public ?KsefNumber $ksef = null,
        #[ORM\Column(type: ElectronicAddressType::NAME, nullable: true)]
        public ?ElectronicAddress $address = null,
        #[ORM\Column(type: DeLeitwegIdType::NAME, nullable: true)]
        public ?LeitwegId $leitweg = null,
    ) {
    }
}
