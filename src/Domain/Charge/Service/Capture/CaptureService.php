<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;

class CaptureService
{
    /** @param iterable<CaptureServiceInterface> $services */
    public function __construct(
        private readonly iterable $services,
        private readonly ChargeUpdateService $chargeUpdateService,
        private readonly ChargeProcessService $chargeProcessService,
    ) {
    }

    public function capture(
        CheckoutCharge $charge,
        ?float $amount,
        bool $auto,
    ): ?CaptureResultDto {
        if (!self::isChargeValid($charge)) {
            return null;
        }

        $service = $this->findService($charge);
        if (!$service) {
            return null;
        }

        $result = $service->capture($charge, $amount);

        $this->processResult($charge, $result, $auto);

        return $result;
    }

    private static function isChargeValid(CheckoutCharge $charge): bool
    {
        if (!$charge->getProvider() || !$charge->getOrderReference()) {
            return false;
        }

        return true;
    }

    private function findService(CheckoutCharge $charge): ?CaptureServiceInterface
    {
        foreach ($this->services as $service) {
            if ($service->hasSupport($charge)) {
                return $service;
            }
        }

        return null;
    }

    private function processResult(CheckoutCharge $charge, CaptureResultDto $result, bool $auto): void
    {
        $this->chargeProcessService->process($charge, $result, false, $auto);
        $this->chargeUpdateService->updateCharge($charge);
    }
}
