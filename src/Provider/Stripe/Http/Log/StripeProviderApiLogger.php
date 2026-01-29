<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Http\Log;

use App\Provider\Stripe\Http\Log\Scrub\StripeBodyScrubber;
use App\Provider\Stripe\Http\Log\Scrub\StripeCardScrubber;
use App\Service\Log\ProviderApiLogger;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use Psr\Log\LoggerInterface;

class StripeProviderApiLogger extends ProviderApiLogger
{
    public function __construct(
        LoggerInterface $providerApiLogger,
    ) {
        parent::__construct($providerApiLogger, [
            new AuthorizationHeaderScrubber(),
            new StripeCardScrubber(),
            new StripeBodyScrubber(),
        ]);
    }
}
