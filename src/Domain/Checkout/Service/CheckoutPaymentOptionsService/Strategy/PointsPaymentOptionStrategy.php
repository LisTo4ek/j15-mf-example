<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;

final readonly class PointsPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::POINTS;
    }

    public function available(Checkout $checkout): bool
    {
        return $checkout->getCurrency() === Currency::USD;
    }
}
