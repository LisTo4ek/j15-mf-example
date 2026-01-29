<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\PaymentOption;

final readonly class WireTransferPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::WIRE_TRANSFER;
    }

    public function available(Checkout $checkout): bool
    {
        if ($checkout->getFlowType() === CheckoutFlowType::BET) {
            return false;
        }

        return true;
    }
}
