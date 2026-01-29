<?php

declare(strict_types=1);

namespace App\Service\Log;

use App\Service\Log\Formatter\JsonFormatter;
use App\Service\Log\Scrub\ApiCardDetailsScrubber;
use App\Service\Log\Scrub\ApiDownloadLinkScrubber;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use App\Service\Log\Scrub\AuthorizationUrlAndBodyScrubber;
use App\Service\Log\Scrub\ChainScrubber;
use App\Service\Log\Scrub\DecryptScrubber;
use Psr\Log\LoggerInterface;

class ApiLogger extends HttpLogger
{
    public function __construct(
        LoggerInterface $apiLogger,
    ) {
        parent::__construct(
            $apiLogger,
            new ChainScrubber([
                new AuthorizationHeaderScrubber(),
                new AuthorizationUrlAndBodyScrubber(),
                new ApiCardDetailsScrubber(),
                new ApiDownloadLinkScrubber(),
                new DecryptScrubber(),
            ]),
            new JsonFormatter(),
        );
    }
}
