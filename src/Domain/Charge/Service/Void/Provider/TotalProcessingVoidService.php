<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\Tp\TpFlow;
use App\Domain\Charge\Service\Void\VoidServiceInterface;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;

class TotalProcessingVoidService implements VoidServiceInterface
{
    public function __construct(
        private readonly TpFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()->isTotalProcessing()
            && $charge->getPaymentOption()->anyNotTerminalCard();
    }

    public function void(CheckoutCharge $charge): ?VoidResultDto
    {
        $refId = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$refId) {
            return null;
        }

        $transactions = [];
        $this->flow->void($charge, $refId, $transactions);

        return VoidResultDto::create($transactions);
    }
}
