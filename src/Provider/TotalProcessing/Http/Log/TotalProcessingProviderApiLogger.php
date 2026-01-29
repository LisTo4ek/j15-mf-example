<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Http\Log;

use App\Provider\TotalProcessing\Http\Log\Scrub\TotalProcessingCardScrubber;
use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class TotalProcessingProviderApiLogger extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $providerApiLogger
    ) {
        parent::__construct($providerApiLogger, [
            new AuthorizationHeaderScrubber(),
            new TotalProcessingCardScrubber(),
        ]);
    }
}
