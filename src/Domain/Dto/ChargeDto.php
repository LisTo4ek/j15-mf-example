<?php

declare(strict_types=1);

namespace App\Domain\Dto;

use App\Entity\Enum\ThreeDSecureStatus;

readonly class ChargeDto
{
    /**
     * @param array<TransactionDto> $transactions
     */
    final protected function __construct(
        public array $transactions,
        public ?ThreeDSecureStatus $threeDSecureStatus,
        public ?NextStepDto $nextStep,
        public bool $notFound,
        public bool $isFinalStatus,
    ) {
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public static function create(
        array $transactions = [],
        ?ThreeDSecureStatus $threeDSecureStatus = null,
        ?NextStepDto $nextStep = null,
        bool $notFound = false,
        bool $isFinalStatus = false,
    ): static {
        return new static(
            $transactions,
            $threeDSecureStatus,
            $nextStep,
            $notFound,
            $isFinalStatus
        );
    }
}
