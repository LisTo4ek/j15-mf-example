<?php

declare(strict_types=1);

namespace App\Service\IpService\Log;

use App\Service\IpService\Log\Scrub\AuthorizationHeaderScrubber;
use App\Service\Log\ProviderApiLogger;
use Psr\Log\LoggerInterface;

class IpServiceApiLog extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $ipServiceLogger,
    ) {
        parent::__construct(
            $ipServiceLogger,
            [
                new AuthorizationHeaderScrubber(),
            ]
        );
    }
}
