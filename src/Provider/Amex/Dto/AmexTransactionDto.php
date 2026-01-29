<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

use App\Provider\Amex\Enum\AmexResultType;
use App\Provider\Amex\Enum\AmexTransactionType;

final readonly class AmexTransactionDto
{
    public function __construct(
        public string $id,
        public AmexTransactionType $type,
        public AmexResultType $result,
        public float $amount,
        public ?\DateTimeImmutable $processedAt = null,
        public ?string $declineReason = null,
    ) {
    }
}
