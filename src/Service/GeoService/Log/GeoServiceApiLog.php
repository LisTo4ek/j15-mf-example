<?php

declare(strict_types=1);

namespace App\Service\GeoService\Log;

use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class GeoServiceApiLog extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $geoServiceLogger,
    ) {
        parent::__construct(
            $geoServiceLogger,
            [
                new AuthorizationHeaderScrubber(),
            ]
        );
    }
}
