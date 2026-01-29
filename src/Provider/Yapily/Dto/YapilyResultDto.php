<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Dto;

use App\Provider\Yapily\Enum\YapilyIsoStatus;
use App\Provider\Yapily\Enum\YapilyStatus;

final readonly class YapilyResultDto
{
    private function __construct(
        public ?YapilyStatus $status,
        public ?YapilyIsoStatus $isoStatus,
        public ?string $paymentRequestId,
        public ?string $declineReason,
        public ?float $amount,
        public ?\DateTimeImmutable $authorisationExpiresAt,
        public ?string $hostedUrl,
        public ?\DateTimeImmutable $statusUpdateDate = null,
    ) {
    }

    public static function create(
        ?YapilyStatus $status = null,
        ?YapilyIsoStatus $isoStatus = null,
        ?string $paymentRequestId = null,
        ?string $declineReason = null,
        ?float $amount = null,
        ?\DateTimeImmutable $authorisationExpiresAt = null,
        ?string $hostedUrl = null,
        ?\DateTimeImmutable $statusUpdateDate = null,
    ): self {
        return new self(
            status: $status,
            isoStatus: $isoStatus,
            paymentRequestId: $paymentRequestId,
            declineReason: $declineReason,
            amount: $amount,
            authorisationExpiresAt: $authorisationExpiresAt,
            hostedUrl: $hostedUrl,
            statusUpdateDate: $statusUpdateDate,
        );
    }
}
