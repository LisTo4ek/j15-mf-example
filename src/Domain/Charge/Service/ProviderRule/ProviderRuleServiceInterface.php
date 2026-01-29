<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\ProviderRule;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;

interface ProviderRuleServiceInterface
{
    /**
     * @return array<ProviderRule>
     */
    public function determineRulesSequence(CheckoutCharge $charge): array;

    public function bestRule(
        CheckoutPayment $payment,
        CheckoutChargeType $type,
        ?Provider $provider = null,
    ): ?ProviderRule;

    public function isAvailable(Checkout $checkout, PaymentOption $paymentOption): bool;
}
