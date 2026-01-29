<?php

declare(strict_types=1);

namespace App\Domain\Transaction\Processor\Command;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

final readonly class CreateCommand
{
    public function __construct(
        public CheckoutCharge $charge,
        public TransactionType $type,
        public float $amount,
        public Provider $provider,
        public TransactionStatus $status,
        public ?string $providerRefId,
        public ?string $declineReason,
        public ?\DateTimeImmutable $processedAt,
        public bool $auto,
    ) {
    }
}
