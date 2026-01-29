<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Entity\Enum\RefundStatus;
use App\Provider\Common\ProviderProcessingStatus;

abstract class RefundStatusService
{
    public static function matchStatus(ProviderProcessingStatus $providerStatus): RefundStatus
    {
        return match ($providerStatus) {
            ProviderProcessingStatus::SUCCEEDED => RefundStatus::OK,
            ProviderProcessingStatus::FAILED => RefundStatus::FAILED,
            default => RefundStatus::PENDING
        };
    }
}
