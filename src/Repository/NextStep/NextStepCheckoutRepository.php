<?php

declare(strict_types=1);

namespace App\Repository\NextStep;

use App\Service\Redis\RedisService;

class NextStepCheckoutRepository
{
    private const NS = 'next_step:checkout:%s';
    private const TTL = 15 * 60; // 15 minutes

    public function __construct(
        private readonly RedisService $redisService,
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function find(string $checkoutId): ?string
    {
        $exData = $this->redisService->getClient()->get(
            self::getDataKey($checkoutId)
        );

        if (!$exData) {
            return null;
        }

        return (string) $exData;
    }

    /**
     * @throws \RedisException
     */
    public function save(string $checkoutId, string $contentId): void
    {
        $this->redisService->getClient()->set(
            self::getDataKey($checkoutId),
            $contentId,
            ['ex' => self::TTL]
        );
    }

    /**
     * @throws \RedisException
     */
    public function clear(string $checkoutId): void
    {
        $this->redisService->getClient()->del(
            self::getDataKey($checkoutId)
        );
    }

    public static function getDataKey(string $checkoutId): string
    {
        return \sprintf(self::NS, $checkoutId);
    }
}
