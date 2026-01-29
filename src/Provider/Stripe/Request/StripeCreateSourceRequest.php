<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Stripe\Request\Resource\StripePaymentCard;

final class StripeCreateSourceRequest extends ProviderRequest
{
    private function __construct(
        protected readonly float $amount,
        protected readonly string $currency,
        protected readonly StripePaymentCard $card,
        protected readonly bool $secure,
    ) {
    }

    public static function create(
        float $amount,
        string $currency,
        StripePaymentCard $card,
        bool $secure = false,
    ): self {
        return new self(
            $amount,
            $currency,
            $card,
            $secure
        );
    }
}
