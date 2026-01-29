<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

class StripePaymentError
{
    protected ?string $charge = null;

    protected ?string $code = null;

    #[JMS\SerializedName('decline_code')]
    protected ?string $declineCode = null;

    protected ?string $message = null;

    protected ?string $type = null;

    #[JMS\SerializedName('payment_intent')]
    protected ?StripePaymentIntent $paymentIntent = null;

    public function getCharge(): ?string
    {
        return $this->charge;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getDeclineCode(): ?string
    {
        return $this->declineCode;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getPaymentIntent(): ?StripePaymentIntent
    {
        return $this->paymentIntent;
    }
}
