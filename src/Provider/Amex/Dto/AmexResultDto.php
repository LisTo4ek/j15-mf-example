<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

use App\Domain\Dto\NextStepDto;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;

final readonly class AmexResultDto
{
    /**
     * @param array<AmexTransactionDto> $transactions
     */
    private function __construct(
        public AmexOrderStatus $orderStatus,
        public AmexAuthenticationStatus $authenticationStatus,
        public ?string $providerRefId,
        public ?string $declineReason,
        public ?float $amount,
        public ?NextStepDto $nextStep,
        public array $transactions,
        public bool $notFound,
        public bool $isFinalStatus,
    ) {
    }

    /**
     * @param array<AmexTransactionDto> $transactions
     */
    public static function create(
        AmexOrderStatus $orderStatus,
        AmexAuthenticationStatus $authenticationStatus,
        ?string $providerRefId = null,
        ?string $declineReason = null,
        ?float $amount = null,
        ?NextStepDto $nextStep = null,
        array $transactions = [],
        bool $notFound = false,
        bool $isFinalStatus = false,
    ): self {
        return new self(
            $orderStatus,
            $authenticationStatus,
            $providerRefId,
            $declineReason,
            $amount,
            $nextStep,
            $transactions,
            $notFound,
            $isFinalStatus
        );
    }

    public function withFinalStatus(bool $isFinalStatus): self
    {
        return new self(
            $this->orderStatus,
            $this->authenticationStatus,
            $this->providerRefId,
            $this->declineReason,
            $this->amount,
            $this->nextStep,
            $this->transactions,
            $this->notFound,
            $isFinalStatus,
        );
    }
}
