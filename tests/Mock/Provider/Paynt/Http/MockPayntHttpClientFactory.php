<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt\Http;

use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Http\HttpClientOptions;
use App\Service\Log\HttpLogger;

class MockPayntHttpClientFactory implements HttpClientFactoryInterface
{
    public function create(HttpClientOptions $options, ?HttpLogger $logger): HttpClientInterface
    {
        return new MockPayntQueryHttpClient();
    }
}
