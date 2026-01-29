<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Charge\Service\Void\VoidServiceInterface;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;

class StripeVoidService implements VoidServiceInterface
{
    public function __construct(
        private readonly StripeFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isStripe() ?? false;
    }

    public function void(CheckoutCharge $charge): ?VoidResultDto
    {
        $piId = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$piId) {
            return VoidResultDto::fail(
                $charge->getAmount(),
                'Authorization reference is empty.'
            );
        }

        $transactions = [];
        $this->flow->void($piId, $transactions);

        return VoidResultDto::create($transactions);
    }
}
