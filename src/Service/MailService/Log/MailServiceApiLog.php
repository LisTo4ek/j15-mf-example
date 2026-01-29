<?php

declare(strict_types=1);

namespace App\Service\MailService\Log;

use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class MailServiceApiLog extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $mailServiceLogger,
    ) {
        parent::__construct(
            $mailServiceLogger,
            [
                new AuthorizationHeaderScrubber(),
            ]
        );
    }
}
