<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;

final class StripeRefundRequest extends ProviderRequest
{
    private function __construct(
        protected readonly string $paymentIntentReference,
        protected readonly float $amount,
    ) {
    }

    public static function create(
        string $paymentIntentReference,
        float $amount,
    ): self {
        return new self($paymentIntentReference, $amount);
    }
}
