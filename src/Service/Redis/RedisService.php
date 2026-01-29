<?php

declare(strict_types=1);

namespace App\Service\Redis;

class RedisService
{
    public function __construct(
        private readonly \Redis $client
    ) {
    }

    public function getClient(): \Redis
    {
        return $this->client;
    }
}
