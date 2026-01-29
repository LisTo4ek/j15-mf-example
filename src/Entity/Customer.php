<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\Customer\CustomerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'customer')]
#[ORM\Entity(repositoryClass: CustomerRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_EXTERNAL_ID', columns: ['externalId'])]
class Customer
{
    #[ORM\Id]
    #[ORM\Column(
        type: 'integer',
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(
        type: 'string',
        length: 255,
        unique: true,
        nullable: false
    )]
    private readonly string $externalId;

    public function __construct(
        string $externalId
    ) {
        $this->externalId = $externalId;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExternalId(): string
    {
        return $this->externalId;
    }
}
