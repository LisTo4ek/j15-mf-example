<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\CaptureServiceInterface;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;

class StripeCaptureService implements CaptureServiceInterface
{
    public function __construct(
        private readonly StripeFlow $flow,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isStripe() ?? false;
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
