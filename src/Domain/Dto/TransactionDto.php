<?php

declare(strict_types=1);

namespace App\Domain\Dto;

use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

final readonly class TransactionDto
{
    public function __construct(
        public TransactionType $type,
        public TransactionStatus $status,
        public ?float $amount = null,
        public ?string $providerRefId = null,
        public ?string $declineReason = null,
        public ?\DateTimeImmutable $processedAt = null,
    ) {
    }
}
