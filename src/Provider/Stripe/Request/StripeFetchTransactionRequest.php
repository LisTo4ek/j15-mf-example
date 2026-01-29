<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;

final class StripeFetchTransactionRequest extends ProviderRequest
{
    private function __construct(
        protected readonly string $paymentIntentReference,
    ) {
    }

    public static function create(
        string $paymentIntentReference,
    ): self {
        return new self($paymentIntentReference);
    }
}
