<?php

declare(strict_types=1);

namespace App\Service\Log;

use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use App\Service\Log\Scrub\ChainScrubber;
use Psr\Log\LoggerInterface;

class EventApiLogger extends HttpLogger
{
    public function __construct(
        LoggerInterface $eventServiceLogger,
    ) {
        parent::__construct(
            $eventServiceLogger,
            new ChainScrubber([
                new AuthorizationHeaderScrubber(),
            ])
        );
    }
}
