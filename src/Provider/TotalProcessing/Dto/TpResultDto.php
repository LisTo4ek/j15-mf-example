<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Dto;

use App\Domain\Dto\NextStepDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\Entity\TpPaymentType;

final readonly class TpResultDto
{
    private function __construct(
        public TpPaymentCode $code,
        public ?TpPaymentType $type,
        public ?string $providerRefId,
        public ?string $merchantId,
        public ?string $declineReason,
        public ?float $amount,
        public ?string $eci,
        public ?NextStepDto $nextStep,
        public ?\DateTimeImmutable $timestamp,
        public bool $isFinalStatus,
    ) {
    }

    public static function create(
        TpPaymentCode $code,
        ?TpPaymentType $type = null,
        ?string $providerRefId = null,
        ?string $merchantId = null,
        ?string $declineReason = null,
        ?float $amount = null,
        ?string $eci = null,
        ?NextStepDto $nextStep = null,
        ?\DateTimeImmutable $timestamp = null,
        bool $isFinalStatus = false,
    ): self {
        return new self(
            $code,
            $type,
            $providerRefId,
            $merchantId,
            $declineReason,
            $amount,
            $eci,
            $nextStep,
            $timestamp,
            $isFinalStatus,
        );
    }

    public function withFinalStatus(bool $isFinalStatus): self
    {
        return new self(
            $this->code,
            $this->type,
            $this->providerRefId,
            $this->merchantId,
            $this->declineReason,
            $this->amount,
            $this->eci,
            $this->nextStep,
            $this->timestamp,
            $isFinalStatus
        );
    }
}
