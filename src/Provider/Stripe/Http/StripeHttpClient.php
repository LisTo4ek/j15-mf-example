<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Http;

use App\Provider\Omnipay\Http\HttpClient;
use App\Provider\Stripe\Http\Log\StripeProviderApiLogger;

class StripeHttpClient extends HttpClient
{
    public function __construct(
        StripeProviderApiLogger $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
