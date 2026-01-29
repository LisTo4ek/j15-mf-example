<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService;

use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;

interface CheckoutPaymentOptionsServiceInterface
{
    public function getPaymentOption(): PaymentOption;

    public function available(Checkout $checkout): bool;
}
