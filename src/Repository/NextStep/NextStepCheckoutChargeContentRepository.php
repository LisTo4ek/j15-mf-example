<?php

declare(strict_types=1);

namespace App\Repository\NextStep;

use App\Service\NextStep\Dto\NextStepDto;
use App\Service\Redis\RedisService;

class NextStepCheckoutChargeContentRepository
{
    private const NS = 'next_step:content:%s';
    private const TTL = 60 * 60; // 60 minutes

    public function __construct(
        private readonly RedisService $redisService,
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function find(string $requestId): ?NextStepDto
    {
        $exData = $this->redisService->getClient()->get(
            self::getDataKey($requestId)
        );

        if (!$exData) {
            return null;
        }

        $exData = \unserialize($exData);
        if (!$exData instanceof NextStepDto) {
            return null;
        }

        return $exData;
    }

    /**
     * @throws \RedisException
     */
    public function save(NextStepDto $dto): void
    {
        $this->redisService->getClient()->set(
            self::getDataKey($dto->requestId),
            \serialize($dto),
            ['ex' => self::TTL]
        );
    }

    /**
     * @throws \RedisException
     */
    public function clear(string $requestId): void
    {
        $this->redisService->getClient()->del(
            self::getDataKey($requestId)
        );
    }

    public static function getDataKey(string $requestId): string
    {
        return \sprintf(self::NS, $requestId);
    }
}
