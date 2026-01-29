<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Enum;

enum StripeThreeDSecureStatusResult: string
{
    case AUTHENTICATED = 'authenticated';
    case EXEMPTED = 'exempted';
    case ATTEMPT_ACKNOWLEDGED = 'attempt_acknowledged';
    case NOT_SUPPORTED = 'not_supported';
    case FAILED = 'failed';
    case PROCESSING_ERROR = 'processing_error';
}
