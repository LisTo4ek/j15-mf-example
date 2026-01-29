<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;

final readonly class PromoCodePaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::PROMO_CODE;
    }

    public function available(Checkout $checkout): bool
    {
        return true;
    }
}
