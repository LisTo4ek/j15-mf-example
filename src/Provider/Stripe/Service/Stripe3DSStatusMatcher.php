<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Service;

use App\Entity\Enum\ThreeDSecureStatus;
use App\Provider\Stripe\Enum\StripeThreeDSecureStatusResult;
use App\Provider\Stripe\Response\Resource\StripeThreeDSecure;

abstract class Stripe3DSStatusMatcher
{
    public static function matchProviderStatus(?StripeThreeDSecure $status): ?ThreeDSecureStatus
    {
        $result = StripeThreeDSecureStatusResult::tryFrom($status?->getResult() ?? '');

        return match ($result) {
            StripeThreeDSecureStatusResult::AUTHENTICATED => ThreeDSecureStatus::AUTHENTICATED,
            StripeThreeDSecureStatusResult::EXEMPTED => ThreeDSecureStatus::EXEMPTED,
            StripeThreeDSecureStatusResult::ATTEMPT_ACKNOWLEDGED => ThreeDSecureStatus::ATTEMPT_ACKNOWLEDGED,
            StripeThreeDSecureStatusResult::NOT_SUPPORTED => ThreeDSecureStatus::NOT_SUPPORTED,
            StripeThreeDSecureStatusResult::FAILED => ThreeDSecureStatus::FAILED,
            StripeThreeDSecureStatusResult::PROCESSING_ERROR => ThreeDSecureStatus::PROCESSING_ERROR,
            default => null,
        };
    }
}
