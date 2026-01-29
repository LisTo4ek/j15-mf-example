<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service\Dto;

use App\Provider\Common\ProviderProcessingStatus;

final readonly class ProviderRefundedDto
{
    private function __construct(
        public ProviderProcessingStatus $status,
        public ?string $providerRefId,
        public ?string $providerTransactionId,
        public ?string $declineReason,
        public ?\DateTimeImmutable $created,
        public ?float $amount,
    ) {
    }

    public static function create(
        ProviderProcessingStatus $status,
        ?string $providerRefId = null,
        ?string $providerTransactionId = null,
        ?string $declineReason = null,
        ?\DateTimeImmutable $created = null,
        ?float $amount = null,
    ): self {
        return new self($status, $providerRefId, $providerTransactionId, $declineReason, $created, $amount);
    }
}
