<?php

declare(strict_types=1);

namespace App\Provider;

use App\Service\Http\HttpClientOptions;

final readonly class ProviderHttpClientOptionsFactory
{
    public function __construct(
        public string $proxy = '',
        public int $timeout = 30,
        public int $connectTimeout = 10,
    ) {
    }

    public function create(): HttpClientOptions
    {
        return new HttpClientOptions(
            proxy: $this->proxy,
            timeout: $this->timeout,
            connectTimeout: $this->connectTimeout,
        );
    }
}
