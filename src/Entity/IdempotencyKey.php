<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Repository\IdempotencyKey\IdempotencyKeyRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Table(name: 'idempotency_key')]
#[ORM\Entity(repositoryClass: IdempotencyKeyRepository::class, readOnly: true)]
class IdempotencyKey
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(
            type: 'uuid',
            unique: true
        )]
        #[ORM\GeneratedValue(strategy: 'NONE')]
        private readonly Uuid $id,
        #[ORM\Column(
            type: 'string',
            length: 255,
            enumType: IdempotencyKeyEntityName::class
        )]
        private readonly IdempotencyKeyEntityName $entityName,
        #[ORM\Column(
            type: 'string',
            length: 255
        )]
        private readonly string $entityId,
    ) {
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getEntityName(): IdempotencyKeyEntityName
    {
        return $this->entityName;
    }

    public function getEntityId(): string
    {
        return $this->entityId;
    }
}
