<?php

declare(strict_types=1);

namespace App\Service\Cache;

use Psr\Cache\CacheException;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use Symfony\Contracts\Service\Attribute\Required;

#[Autoconfigure(calls: [['setCache' => ['@redis_cache']]])]
trait CacheTrait
{
    private ?CacheItemPoolInterface $cache = null;

    /**
     * @var array<string, mixed>
     */
    private array $local = [];

    #[Required]
    public function setCache(CacheItemPoolInterface $cache): void
    {
        $this->cache = $cache;
    }

    /**
     * @throws CacheException
     */
    protected function getWithCacheLocal(string $key, callable $callback, ?int $ttl = 3600): mixed
    {
        if (isset($this->local[$key])) {
            return $this->local[$key];
        }

        $value = $this->getWithCache($key, $callback, $ttl);
        if ($value) {
            $this->local[$key] = $value;
        }

        return $value;
    }

    /**
     * @throws CacheException
     */
    protected function getWithCache(string $key, callable $callback, ?int $ttl = 3600): mixed
    {
        $item = $this->cache?->getItem($key);
        if ($item?->isHit()) {
            $value = $item->get();
        } else {
            [$value, $callbackTtl] = $callback($key);
            if (!$value) {
                return null;
            }

            $callbackTtl = $callbackTtl ?? $ttl;
            if ($item && $callbackTtl > 0) {
                $item->set($value)->expiresAfter($callbackTtl);
                $this->cache?->save($item);
            }
        }

        return $value;
    }

    /**
     * @throws CacheException
     */
    protected function clear(string $key): bool
    {
        unset($this->local[$key]);

        return (bool) $this->cache?->deleteItem($key);
    }
}
