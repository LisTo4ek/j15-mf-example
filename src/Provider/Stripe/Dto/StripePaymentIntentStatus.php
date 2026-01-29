<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

enum StripePaymentIntentStatus: string
{
    case CANCELED = 'canceled';
    case PROCESSING = 'processing';
    case REQUIRES_ACTION = 'requires_action';
    case REQUIRES_CAPTURE = 'requires_capture';
    case REQUIRES_CONFIRMATION = 'requires_confirmation';
    case REQUIRES_PAYMENT_METHOD = 'requires_payment_method';
    case SUCCEEDED = 'succeeded';
    case FAILED = 'failed';

    public function isCanceled(): bool
    {
        return $this === self::CANCELED;
    }

    public function isProcessing(): bool
    {
        return $this === self::PROCESSING;
    }

    public function isRequiresAction(): bool
    {
        return $this === self::REQUIRES_ACTION;
    }

    public function isRequiresCapture(): bool
    {
        return $this === self::REQUIRES_CAPTURE;
    }

    public function isRequiresConfirmation(): bool
    {
        return $this === self::REQUIRES_CONFIRMATION;
    }

    public function isRequiresPaymentMethod(): bool
    {
        return $this === self::REQUIRES_PAYMENT_METHOD;
    }

    public function isSucceeded(): bool
    {
        return $this === self::SUCCEEDED;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }
}
