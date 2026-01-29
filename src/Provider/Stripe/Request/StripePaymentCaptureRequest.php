<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;

final class StripePaymentCaptureRequest extends ProviderRequest
{
    private function __construct(
        protected readonly string $captureTransactionId,
        protected readonly string $paymentIntentReference,
        protected readonly ?float $amount,
        protected readonly ?string $currency,
    ) {
    }

    public static function create(
        string $captureTransactionId,
        string $paymentIntentReference,
        ?float $amount = null,
        ?string $currency = null,
    ): self {
        return new self($captureTransactionId, $paymentIntentReference, $amount, $currency);
    }
}
