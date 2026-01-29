<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;

class StripeCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly StripeFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isStripe() ?? false;
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        $transactions = [];
        $resultDto = $this->flow->check($charge, $transactions);
        if (!$resultDto) {
            return null;
        }

        if (!$resultDto->id) {
            return CheckResultDto::create(notFound: true);
        }

        return CheckResultDto::create($transactions, $resultDto->threeDSecureStatus);
    }
}
