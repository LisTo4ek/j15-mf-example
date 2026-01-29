<?php

declare(strict_types=1);

namespace App\Domain\IdempotencyKey\Service;

use App\Domain\IdempotencyKey\Builder\IdempotencyKeyBuilder;
use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Processor\IdempotencyKeyProcessor;
use App\Entity\IdempotencyKey;

class IdempotencyKeyService
{
    public function __construct(
        private readonly IdempotencyKeyProcessor $processor,
    ) {
    }

    public function create(IdempotencyKeyCreateDto $createDto): IdempotencyKey
    {
        $idempotencyKey = IdempotencyKeyBuilder::create($createDto);

        $this->processor->create($idempotencyKey);

        return $idempotencyKey;
    }
}
