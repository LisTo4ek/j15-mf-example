<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;

class VoidService
{
    /** @param iterable<VoidServiceInterface> $services */
    public function __construct(
        private readonly iterable $services,
        private readonly ChargeUpdateService $chargeUpdateService,
        private readonly ChargeProcessService $chargeProcessService,
    ) {
    }

    public function void(CheckoutCharge $charge): ?VoidResultDto
    {
        if (!self::isChargeValid($charge)) {
            return null;
        }

        $service = $this->findService($charge);
        if (!$service) {
            return null;
        }

        $result = $service->void($charge);

        if ($result) {
            $this->processResult($charge, $result);
        }

        return $result;
    }

    private function findService(CheckoutCharge $charge): ?VoidServiceInterface
    {
        foreach ($this->services as $service) {
            if ($service->hasSupport($charge)) {
                return $service;
            }
        }

        return null;
    }

    private static function isChargeValid(CheckoutCharge $charge): bool
    {
        if (!$charge->getProvider() || !$charge->getOrderReference()) {
            return false;
        }

        return true;
    }

    private function processResult(CheckoutCharge $charge, VoidResultDto $result): void
    {
        $this->chargeProcessService->process($charge, $result, false);
        $this->chargeUpdateService->updateCharge($charge);

        if ($charge->getStatus() === CheckoutChargeStatus::AUTHORIZED) {
            // Schedule check status.
            $this->chargeUpdateService->pendingCharge($charge);
        }
    }
}
