<?php

declare(strict_types=1);

namespace App\Service\UserService\Log;

use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use App\Service\Log\Scrub\AuthorizationUrlAndBodyScrubber;
use Psr\Log\LoggerInterface;

class UserServiceApiLogger extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $authLogger,
    ) {
        parent::__construct(
            $authLogger,
            [
                new AuthorizationHeaderScrubber(),
                new AuthorizationUrlAndBodyScrubber(),
            ],
        );
    }
}
