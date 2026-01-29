<?php

declare(strict_types=1);

namespace App\Service\NextStep;

use App\Entity\CheckoutCharge;
use App\Repository\NextStep\NextStepCheckoutChargeRepository;

class NextStepChargeService
{
    public function __construct(
        private readonly NextStepCheckoutChargeRepository $repository
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function find(CheckoutCharge $charge): ?string
    {
        return $this->repository->find(self::generateId($charge));
    }

    /**
     * @throws \RedisException
     */
    public function save(CheckoutCharge $charge, string $requestId): void
    {
        $this->repository->save(self::generateId($charge), $requestId);
    }

    /**
     * @throws \RedisException
     */
    public function clear(CheckoutCharge $charge): void
    {
        $this->repository->clear(self::generateId($charge));
    }

    private static function generateId(CheckoutCharge $charge): string
    {
        return \sprintf('%s\%s', $charge->getCheckout()->getId(), $charge->getId());
    }
}
