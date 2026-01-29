<?php

declare(strict_types=1);

namespace App\Domain\Transaction\Processor\Command;

use App\Entity\Enum\TransactionStatus;

final readonly class UpdateCommand
{
    public function __construct(
        public ?TransactionStatus $status,
        public ?string $providerRefId,
        public ?string $declineReason,
        public ?\DateTimeImmutable $processedAt,
        public ?float $amount,
    ) {
    }
}
