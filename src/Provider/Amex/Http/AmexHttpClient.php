<?php

declare(strict_types=1);

namespace App\Provider\Amex\Http;

use App\Provider\Amex\Http\Log\AmexProviderApiLog;
use App\Provider\Omnipay\Http\HttpClient;

class AmexHttpClient extends HttpClient
{
    public function __construct(
        AmexProviderApiLog $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
