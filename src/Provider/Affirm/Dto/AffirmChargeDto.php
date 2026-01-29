<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Dto;

use App\Provider\Affirm\Enum\AffirmStatus;

final readonly class AffirmChargeDto
{
    public function __construct(
        public string $id,
        public AffirmStatus $status,
        public int $amount,
        public int $refundedAmount,
        public \DateTimeImmutable $createdAt,
    ) {
    }
}
