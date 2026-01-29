<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Service;

use App\Provider\Common\Provider3DsStatus;
use App\Provider\TotalProcessing\Response\TotalProcessingErrorResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingPaymentResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingThreeDSecureResponse;

abstract class TotalProcessing3DSStatusMatcher
{
    public static function matchProviderStatus(
        TotalProcessingThreeDSecureResponse|TotalProcessingPaymentResponse|TotalProcessingErrorResponse $response,
    ): ?Provider3DsStatus {
        if ($response instanceof TotalProcessingErrorResponse) {
            return null;
        }

        return match ($response->getThreeDSecure()?->getEci()) {
            '02', '05' => Provider3DsStatus::AUTHENTICATED,
            '06', '01' => Provider3DsStatus::ATTEMPT_ACKNOWLEDGED,
            '07', '00' => Provider3DsStatus::FAILED,
            default => null,
        };
    }

    public static function isSupported(?string $eci): bool
    {
        return \in_array($eci ?? '', ['01', '06'], true);
    }
}
