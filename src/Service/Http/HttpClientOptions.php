<?php

declare(strict_types=1);

namespace App\Service\Http;

final readonly class HttpClientOptions
{
    /**
     * @param array<string, mixed> $headers
     */
    public function __construct(
        public string $proxy = '',
        public array $headers = [],
        public int $timeout = 30,
        public int $connectTimeout = 10,
    ) {
    }
}
