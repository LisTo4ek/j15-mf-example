<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Dto;

use App\Domain\Dto\NextStepDto;
use App\Provider\NetBanx\Response\NetBanxStatus;

final readonly class NetBanxResultDto
{
    private function __construct(
        public NetBanxStatus $status,
        public ?string $providerRefId,
        public ?string $declineReason,
        public ?float $amount,
        public ?NextStepDto $nextStep,
    ) {
    }

    public static function create(
        NetBanxStatus $status,
        ?string $providerRefId = null,
        ?string $declineReason = null,
        ?float $amount = null,
        ?NextStepDto $nextStep = null,
    ): self {
        return new self($status, $providerRefId, $declineReason, $amount, $nextStep);
    }
}
