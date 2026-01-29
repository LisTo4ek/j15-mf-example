<?php

declare(strict_types=1);

namespace App\Provider\Common\Dto;

use App\Domain\Dto\NextStepDto;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

final readonly class ProviderConfirmedResultDto
{
    private function __construct(
        public TransactionStatus $status,
        public ?TransactionType $type,
        public ?string $providerRefId,
        public ?string $providerTransactionId,
        public ?NextStepDto $nextStep,
        public bool $requiredConfirmation,
        public ?string $declineReason,
        public ?ThreeDSecureStatus $threeDSecureStatus,
        public ?float $amount,
    ) {
    }

    public static function create(
        TransactionStatus $status,
        ?TransactionType $type,
        ?string $providerRefId,
        ?string $providerTransactionId,
        ?NextStepDto $nextStep,
        bool $requiredConfirmation = false,
        ?string $declineReason = null,
        ?ThreeDSecureStatus $threeDSecureStatus = null,
        ?float $amount = null,
    ): self {
        return new self(
            $status,
            $type,
            $providerRefId,
            $providerTransactionId,
            $nextStep,
            $requiredConfirmation,
            $declineReason,
            $threeDSecureStatus,
            $amount
        );
    }
}
