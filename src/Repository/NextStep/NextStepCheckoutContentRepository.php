<?php

declare(strict_types=1);

namespace App\Repository\NextStep;

use App\Service\Redis\RedisService;
use Symfony\Component\Uid\Uuid;

class NextStepCheckoutContentRepository
{
    private const NS = 'next_step:checkout:content:%s';
    private const TTL = 15 * 60; // 15 minutes

    public function __construct(
        private readonly RedisService $redisService,
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function find(string $contentId): ?string
    {
        $exData = $this->redisService->getClient()->get(
            self::getDataKey($contentId)
        );

        if (!$exData) {
            return null;
        }

        return $exData;
    }

    /**
     * @throws \RedisException
     */
    public function save(string $checkoutId): string
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->redisService->getClient()->set(
            self::getDataKey($contentId),
            $checkoutId,
            ['ex' => self::TTL]
        );

        return $contentId;
    }

    /**
     * @throws \RedisException
     */
    public function clear(string $contentId): void
    {
        $this->redisService->getClient()->del(
            self::getDataKey($contentId)
        );
    }

    public static function getDataKey(string $contentId): string
    {
        return \sprintf(self::NS, $contentId);
    }
}
