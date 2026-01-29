<?php

declare(strict_types=1);

namespace App\Provider\Common;

// TODO: remove it

/**
 * @deprecated
 */
enum ProviderProcessingStatus
{
    case SUCCEEDED;
    case FAILED;
    case PROCESSING;
    case INCOMPLETE;
    case CANCELED;
    case AUTHORIZED;
    case VOIDED;
    case UNSUPPORTED;
}
