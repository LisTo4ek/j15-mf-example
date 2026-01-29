<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Dto;

use App\Provider\Affirm\Enum\AffirmTransactionType;

final readonly class AffirmTransactionDto
{
    public function __construct(
        public AffirmTransactionType $type,
        public string $id,
        public ?int $amount,
        public \DateTimeImmutable $createdAt,
    ) {
    }
}
