<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\CaptureServiceInterface;
use App\Domain\Charge\Service\Provider\Tp\TpFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;

class TpCaptureService implements CaptureServiceInterface
{
    public function __construct(
        private readonly TpFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isTotalProcessing()
            && $charge->getPaymentOption()->anyNotTerminalCard();
    }

    public function capture(CheckoutCharge $charge, ?float $amount): CaptureResultDto
    {
        $amount ??= $charge->getAmount();

        $transactionId = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (!$transactionId) {
            return CaptureResultDto::fail($amount, 'Authorization reference is empty.');
        }

        $transactions = [];
        $this->flow->capture($charge, $transactionId, $amount, $transactions);

        return CaptureResultDto::create($transactions);
    }
}
