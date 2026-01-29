<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;

class CheckStatusService
{
    /** @param iterable<CheckStatusServiceInterface> $services */
    public function __construct(
        private readonly iterable $services,
        private readonly ChargeUpdateService $chargeUpdateService,
        private readonly ChargeProcessService $chargeProcessService,
    ) {
    }

    public function checkStatus(CheckoutCharge $charge, bool $force): bool
    {
        if ($charge->isFinalStatus()) {
            return false;
        }

        if (!$force && !\in_array($charge->getStatus(), CheckoutChargeStatus::getCheckableStatuses(), true)) {
            return false;
        }

        if (!$charge->getProvider() || !$charge->getOrderReference()) {
            $this->processResult($charge, CheckResultDto::create(notFound: true));

            return true;
        }

        $service = $this->findService($charge);
        if (!$service) {
            return false;
        }

        $result = $service->checkStatus($charge);

        $this->processResult($charge, $result);

        return true;
    }

    private function findService(CheckoutCharge $charge): ?CheckStatusServiceInterface
    {
        foreach ($this->services as $service) {
            if ($service->hasSupport($charge)) {
                return $service;
            }
        }

        return null;
    }

    private function processResult(CheckoutCharge $charge, ?CheckResultDto $result): void
    {
        if (!$result) {
            $this->chargeUpdateService->pendingCharge($charge);

            return;
        }

        $this->chargeProcessService->process($charge, $result);
        $this->chargeUpdateService->updateCharge($charge, $result);
    }
}
