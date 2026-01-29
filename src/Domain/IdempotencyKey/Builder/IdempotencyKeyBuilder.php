<?php

declare(strict_types=1);

namespace App\Domain\IdempotencyKey\Builder;

use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Entity\IdempotencyKey;

abstract class IdempotencyKeyBuilder
{
    public static function create(IdempotencyKeyCreateDto $dto): IdempotencyKey
    {
        return new IdempotencyKey(
            $dto->id,
            $dto->entityName,
            $dto->entityId
        );
    }
}
