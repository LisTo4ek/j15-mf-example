<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

use App\Domain\Dto\NextStepDto;
use App\Entity\Enum\ThreeDSecureStatus;

final readonly class StripeResultDto
{
    /**
     * @param array<StripeChargeDto>|null $charges
     * @param array<StripeRefundDto>|null $refunds
     */
    private function __construct(
        public StripePaymentIntentStatus $status,
        public ?string $id,
        public ?string $merchantId,
        public ?string $captureTransactionId,
        public ?string $declineReason,
        public ?float $amount,
        public ?float $amountCaptured,
        public ?NextStepDto $nextStep,
        public ?ThreeDSecureStatus $threeDSecureStatus,
        public ?array $charges,
        public ?array $refunds,
        public ?\DateTimeImmutable $created,
        public bool $isFinalStatus,
    ) {
    }

    /**
     * @param array<StripeChargeDto>|null $charges
     * @param array<StripeRefundDto>|null $refunds
     */
    public static function create(
        StripePaymentIntentStatus $status,
        ?string $id = null,
        ?string $merchantId = null,
        ?string $captureTransactionId = null,
        ?string $declineReason = null,
        ?float $amount = null,
        ?float $amountCaptured = null,
        ?NextStepDto $nextStep = null,
        ?ThreeDSecureStatus $threeDSecureStatus = null,
        ?array $charges = null,
        ?array $refunds = null,
        ?\DateTimeImmutable $created = null,
        bool $isFinalStatus = false,
    ): self {
        return new self(
            $status,
            $id,
            $merchantId,
            $captureTransactionId,
            $declineReason,
            $amount,
            $amountCaptured,
            $nextStep,
            $threeDSecureStatus,
            $charges,
            $refunds,
            $created,
            $isFinalStatus
        );
    }

    public function withFinalStatus(bool $isFinalStatus): self
    {
        return new self(
            $this->status,
            $this->id,
            $this->merchantId,
            $this->captureTransactionId,
            $this->declineReason,
            $this->amount,
            $this->amountCaptured,
            $this->nextStep,
            $this->threeDSecureStatus,
            $this->charges,
            $this->refunds,
            $this->created,
            $isFinalStatus
        );
    }
}
