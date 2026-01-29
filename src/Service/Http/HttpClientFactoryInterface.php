<?php

declare(strict_types=1);

namespace App\Service\Http;

use App\Service\Log\HttpLogger;

interface HttpClientFactoryInterface
{
    public function create(HttpClientOptions $options, ?HttpLogger $logger): HttpClientInterface;
}
