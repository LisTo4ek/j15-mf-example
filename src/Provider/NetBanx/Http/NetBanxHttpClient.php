<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Http;

use App\Provider\NetBanx\Http\Log\NetBanxProviderApiLogger;
use App\Provider\Omnipay\Http\HttpClient;

class NetBanxHttpClient extends HttpClient
{
    public function __construct(
        NetBanxProviderApiLogger $logger,
        string $providerProxy,
    ) {
        parent::__construct($logger, $providerProxy);
    }
}
