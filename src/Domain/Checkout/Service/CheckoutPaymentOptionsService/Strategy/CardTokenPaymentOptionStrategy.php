<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;

final readonly class CardTokenPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::CARD_TOKEN;
    }

    public function available(Checkout $checkout): bool
    {
        return \in_array($checkout->getCurrency(), [Currency::GBP, Currency::EUR, Currency::USD], true);
    }
}
