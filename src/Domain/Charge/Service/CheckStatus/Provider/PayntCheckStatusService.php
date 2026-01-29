<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\Tp\TpCheckStatusProcessor;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Provider\Paynt\PayntQueryService;

class PayntCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly PayntQueryService $provider,
        private readonly TpCheckStatusProcessor $service,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()->isPaynt()
            && $charge->getPaymentOption()->anyNotTerminalCard();
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        return $this->service->checkStatus($this->provider, $charge);
    }
}
