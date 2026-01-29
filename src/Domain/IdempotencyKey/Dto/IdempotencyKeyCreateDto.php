<?php

declare(strict_types=1);

namespace App\Domain\IdempotencyKey\Dto;

use App\Entity\Enum\IdempotencyKeyEntityName;
use Symfony\Component\Uid\Uuid;

final class IdempotencyKeyCreateDto
{
    private function __construct(
        public readonly Uuid $id,
        public readonly IdempotencyKeyEntityName $entityName,
        public string $entityId,
    ) {
    }

    public static function create(
        Uuid $id,
        IdempotencyKeyEntityName $entityName,
        string $entityId,
    ): self {
        return new self($id, $entityName, $entityId);
    }
}
