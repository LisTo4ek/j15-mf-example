<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Service;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Service\Cache\CacheTrait;
use Psr\Cache\CacheException;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

class PaymentVerificationContentStorage
{
    use CacheTrait;

    public function __construct(
        CacheItemPoolInterface $paymentVerificationCache,
        private readonly int $ttl,
    ) {
        $this->setCache($paymentVerificationCache);
    }

    public function getContent(string $contentId): ?PaymentVerificationContentDto
    {
        try {
            return $this->getFromCache($contentId);
        } catch (CacheException) {
            return null;
        }
    }

    public function saveContent(PaymentVerificationContentDto $content): void
    {
        try {
            $this->clear($content->id);
            $this->save($content->id, $content, $this->ttl);
        } catch (CacheException) {
            return;
        }
    }

    public function clearContent(string $contentId): void
    {
        try {
            $this->clear($contentId);
        } catch (CacheException) {
            return;
        }
    }

    /**
     * @throws InvalidArgumentException
     */
    private function getFromCache(string $contentId): ?PaymentVerificationContentDto
    {
        $item = $this->cache?->getItem($contentId);

        if (!$item?->isHit()) {
            return null;
        }

        return $item->get();
    }

    /**
     * @throws InvalidArgumentException
     */
    private function save(string $contentId, PaymentVerificationContentDto $content, int $ttl): void
    {
        $item = $this->cache?->getItem($contentId);
        $item?->set($content);
        $item?->expiresAfter($ttl);

        $this->cache?->save($item);
    }
}
