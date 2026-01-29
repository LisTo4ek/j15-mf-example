<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Log;

use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class YapilyApiLog extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $providerApiLogger,
    ) {
        parent::__construct(
            $providerApiLogger,
            [
                new AuthorizationHeaderScrubber(),
            ],
        );
    }
}
