<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response;

use App\Provider\Stripe\Response\Resource\StripePaymentError;
use JMS\Serializer\Annotation as JMS;

final class StripeErrorResponse extends StripeResponse
{
    protected ?string $status = null;

    protected ?StripePaymentError $error = null;

    #[JMS\SerializedName('last_payment_error')]
    protected ?StripePaymentError $lastPaymentError = null;

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getError(): ?StripePaymentError
    {
        return $this->error;
    }

    public function getLastPaymentError(): ?StripePaymentError
    {
        return $this->lastPaymentError;
    }
}
