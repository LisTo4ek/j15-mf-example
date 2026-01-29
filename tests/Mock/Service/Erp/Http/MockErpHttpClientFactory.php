<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\Erp\Http;

use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Http\HttpClientOptions;
use App\Service\Log\HttpLogger;

class MockErpHttpClientFactory implements HttpClientFactoryInterface
{
    public function create(HttpClientOptions $options, ?HttpLogger $logger): HttpClientInterface
    {
        return new MockErpHttpClient();
    }
}
