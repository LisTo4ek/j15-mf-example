<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Http;

use App\Provider\Omnipay\Http\HttpClient;
use App\Service\Log\ProviderApiLogger;

class TotalProcessingHttpClient extends HttpClient
{
    public function __construct(
        ProviderApiLogger $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
