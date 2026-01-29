<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService;

use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;

class CheckoutPaymentOptionsService
{
    /**
     * @param iterable<CheckoutPaymentOptionsServiceInterface> $strategies
     */
    public function __construct(
        private readonly iterable $strategies,
    ) {
    }

    /**
     * @return array<PaymentOption>
     */
    public function determine(Checkout $checkout): array
    {
        $paymentOptions = [];
        foreach ($this->strategies as $strategy) {
            if ($strategy->available($checkout)) {
                $paymentOptions[] = $strategy->getPaymentOption();
            }
        }

        \usort(
            $paymentOptions,
            static fn (PaymentOption $a, PaymentOption $b)
            => PaymentOptionPriorityService::priority($a) <=> PaymentOptionPriorityService::priority($b)
        );

        return $paymentOptions;
    }
}
