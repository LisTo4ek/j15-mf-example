<?php

declare(strict_types=1);

namespace App\Service\Erp\Log;

use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use App\Service\Log\Scrub\AuthorizationUrlAndBodyScrubber;
use Psr\Log\LoggerInterface;

class ErpApiLog extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $erpLogger,
    ) {
        parent::__construct(
            $erpLogger,
            [
                new AuthorizationHeaderScrubber(),
                new AuthorizationUrlAndBodyScrubber(),
            ],
        );
    }
}
