<?php

declare(strict_types=1);

namespace App\Repository\NextStep;

use App\Service\Redis\RedisService;

class NextStepCheckoutChargeRepository
{
    private const NS = 'next_step:charge:%s';
    private const TTL = 15 * 60; // 15 minutes

    public function __construct(
        private readonly RedisService $redisService,
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function find(string $id): ?string
    {
        $exData = $this->redisService->getClient()->get(
            self::getDataKey($id)
        );

        if (!$exData) {
            return null;
        }

        return (string) $exData;
    }

    /**
     * @throws \RedisException
     */
    public function save(string $id, string $requestId): void
    {
        $this->redisService->getClient()->set(
            self::getDataKey($id),
            $requestId,
            ['ex' => self::TTL]
        );
    }

    /**
     * @throws \RedisException
     */
    public function clear(string $id): void
    {
        $this->redisService->getClient()->del(
            self::getDataKey($id)
        );
    }

    public static function getDataKey(string $id): string
    {
        return \sprintf(self::NS, $id);
    }
}
