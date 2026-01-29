<?php

declare(strict_types=1);

namespace App\Provider\Tp\Http\Log;

use App\Provider\Tp\Http\Log\Scrub\TpCardScrubber;
use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class TpApiLogger extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $providerApiLogger
    ) {
        parent::__construct($providerApiLogger, [
            new AuthorizationHeaderScrubber(),
            new TpCardScrubber(),
        ]);
    }
}
