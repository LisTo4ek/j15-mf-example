<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\Tp\TpCheckStatusProcessor;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Provider\Paynt\PayntTerminalQueryService;

class PayntTerminalCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly PayntTerminalQueryService $provider,
        private readonly TpCheckStatusProcessor $service,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()->isPaynt()
            && $charge->getPaymentOption()->anyTerminalCard();
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        return $this->service->checkStatus($this->provider, $charge);
    }
}
