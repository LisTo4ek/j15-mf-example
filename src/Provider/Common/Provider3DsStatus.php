<?php

declare(strict_types=1);

namespace App\Provider\Common;

/**
 * @deprecated Use ThreeDSecureStatus
 */
enum Provider3DsStatus: string
{
    case AUTHENTICATED = 'AUTHENTICATED';
    case ATTEMPT_ACKNOWLEDGED = 'ATTEMPT_ACKNOWLEDGED';
    case EXEMPTED = 'EXEMPTED';
    case NOT_SUPPORTED = 'NOT_SUPPORTED';
    case FAILED = 'FAILED';
    case PROCESSING_ERROR = 'PROCESSING_ERROR';
}
