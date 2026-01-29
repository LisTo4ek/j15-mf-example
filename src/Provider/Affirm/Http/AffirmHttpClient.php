<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Http;

use App\Provider\Affirm\Http\Log\AffirmProviderApiLog;
use App\Provider\Omnipay\Http\HttpClient;

class AffirmHttpClient extends HttpClient
{
    public function __construct(
        AffirmProviderApiLog $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
