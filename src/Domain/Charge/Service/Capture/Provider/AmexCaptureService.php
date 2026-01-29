<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\CaptureServiceInterface;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;

class AmexCaptureService implements CaptureServiceInterface
{
    protected const bool WITH_AIRLINE_DATA = false;

    public function __construct(
        private readonly AmexFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isAmex() ?? false;
    }

    public function capture(CheckoutCharge $charge, ?float $amount): CaptureResultDto
    {
        $amount ??= $charge->getAmount();

        $orderId = $charge->getOrderReference();
        $transactionId = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION)?->getProviderRefId();
        if (empty($orderId) || empty($transactionId)) {
            return CaptureResultDto::fail($amount, 'Order/Authorization reference is empty.');
        }

        $transactions = [];
        $this->flow->capture($charge, $transactionId, $amount, $transactions, static::WITH_AIRLINE_DATA);

        return CaptureResultDto::create($transactions);
    }
}
