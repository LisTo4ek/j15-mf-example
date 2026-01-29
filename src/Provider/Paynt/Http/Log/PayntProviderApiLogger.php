<?php

declare(strict_types=1);

namespace App\Provider\Paynt\Http\Log;

use App\Provider\Paynt\Http\Log\Scrub\PayntCardScrubber;
use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class PayntProviderApiLogger extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $providerApiLogger
    ) {
        parent::__construct($providerApiLogger, [
            new AuthorizationHeaderScrubber(),
            new PayntCardScrubber(),
        ]);
    }
}
