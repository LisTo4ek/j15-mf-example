<?php

declare(strict_types=1);

namespace App\Service\Log;

use App\Service\Log\Formatter\JsonFormatter;
use App\Service\Log\Scrub\ChainScrubber;
use App\Service\Log\Scrub\ScrubberInterface;
use Psr\Log\LoggerInterface;

class ProviderApiLogger extends HttpLogger
{
    /**
     * @param array<ScrubberInterface> $scrubbers
     */
    public function __construct(
        LoggerInterface $providerApiLogger,
        array $scrubbers = [],
    ) {
        parent::__construct(
            $providerApiLogger,
            new ChainScrubber($scrubbers),
            new JsonFormatter(),
        );
    }
}
