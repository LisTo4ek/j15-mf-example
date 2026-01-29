<?php

declare(strict_types=1);

namespace App\Service\InMemoryStorage;

use App\Service\Cache\CacheTrait;
use Psr\Cache\CacheException;

class InMemoryStorageService
{
    use CacheTrait;

    private const NS = 'ps-in-mem-%s-%s';

    public function __construct(
        private readonly string $autoCancelInterval,
    ) {
    }

    /**
     * @throws CacheException
     */
    public function get(string $id, string $field): mixed
    {
        $key = self::getKey($id, $field);

        return $this->getWithCacheLocal($key, static fn () => [null, null]);
    }

    /**
     * @throws CacheException
     */
    public function set(string $id, string $field, mixed $value): void
    {
        $key = self::getKey($id, $field);

        $this->clear($key);
        $this->getWithCacheLocal($key, fn () => [$value, $this->getTtl()]);
    }

    private static function getKey(string $id, string $field): string
    {
        return \sprintf(self::NS, $id, $field);
    }

    /**
     * @throws \Exception
     */
    private function getTtl(): int
    {
        $reference = new \DateTimeImmutable();
        $endTime = $reference->add(new \DateInterval($this->autoCancelInterval));

        return $endTime->getTimestamp() - $reference->getTimestamp();
    }
}
