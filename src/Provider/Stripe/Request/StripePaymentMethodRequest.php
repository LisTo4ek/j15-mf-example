<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Stripe\Request\Resource\StripePaymentCard;

final class StripePaymentMethodRequest extends ProviderRequest
{
    private function __construct(
        protected readonly ?StripePaymentCard $card,
    ) {
    }

    public static function create(
        ?StripePaymentCard $card = null,
    ): self {
        return new self(
            $card,
        );
    }
}
