<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;

final readonly class AffirmPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    private const float MIN_AFFIRM_USD_AMOUNT = 500.0;

    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::AFFIRM;
    }

    public function available(Checkout $checkout): bool
    {
        $currency = $checkout->getCurrency();

        if ($currency !== Currency::USD) {
            return false;
        }

        if ($checkout->getAmount() < self::MIN_AFFIRM_USD_AMOUNT) {
            return false;
        }

        return true;
    }
}
