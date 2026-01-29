<?php

declare(strict_types=1);

namespace App\Provider\Paynt\Http;

use App\Provider\Paynt\Http\Log\PayntProviderApiLogger;
use App\Provider\TotalProcessing\Http\TotalProcessingHttpClient;

class PayntHttpClient extends TotalProcessingHttpClient
{
    public function __construct(
        PayntProviderApiLogger $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
