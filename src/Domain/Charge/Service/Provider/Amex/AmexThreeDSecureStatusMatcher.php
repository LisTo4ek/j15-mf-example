<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Entity\Enum\ThreeDSecureStatus;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;

abstract class AmexThreeDSecureStatusMatcher
{
    public static function matchStatus(AmexAuthenticationStatus $status): ?ThreeDSecureStatus
    {
        return match ($status) {
            AmexAuthenticationStatus::FAILED,
            AmexAuthenticationStatus::REJECTED => ThreeDSecureStatus::FAILED,

            AmexAuthenticationStatus::SUCCESSFUL => ThreeDSecureStatus::AUTHENTICATED,

            AmexAuthenticationStatus::EXEMPT => ThreeDSecureStatus::EXEMPTED,

            AmexAuthenticationStatus::ATTEMPTED => ThreeDSecureStatus::ATTEMPT_ACKNOWLEDGED,

            AmexAuthenticationStatus::NOT_SUPPORTED => ThreeDSecureStatus::NOT_SUPPORTED,

            default => null
        };
    }
}
