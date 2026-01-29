<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Tp;

use App\Entity\Enum\ThreeDSecureStatus;

class TpThreeDSecureStatusMatcher
{
    public function matchStatus(?string $eci): ?ThreeDSecureStatus
    {
        if (!$eci) {
            return null;
        }

        return match ($eci) {
            '02', '05' => ThreeDSecureStatus::AUTHENTICATED,
            '06', '01' => ThreeDSecureStatus::ATTEMPT_ACKNOWLEDGED,
            '07', '00' => ThreeDSecureStatus::FAILED,
            default => null,
        };
    }
}
