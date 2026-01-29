<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;

readonly class RedisCheck implements CheckInterface
{
    private const NAME = 'redis';

    public function __construct(
        private \Redis $redis
    ) {
    }

    public function check(): CheckDto
    {
        try {
            if ($this->redis->ping()) {
                return new CheckDto(self::NAME, true, 'ok');
            }

            return new CheckDto(self::NAME, false, 'ping error');
        } catch (\Throwable $e) {
            return new CheckDto(self::NAME, false, $e->getMessage());
        }
    }
}
