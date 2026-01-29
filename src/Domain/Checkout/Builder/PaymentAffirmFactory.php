<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\PaymentAffirm;

class PaymentAffirmFactory
{
    public static function create(string $orderId, string $affirmCheckoutId): PaymentAffirm
    {
        return new PaymentAffirm($orderId, $affirmCheckoutId);
    }
}
