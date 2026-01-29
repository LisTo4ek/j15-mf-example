<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

final class StripePaymentMethodDetails
{
    protected ?StripePaymentCard $card = null;

    public function getCard(): ?StripePaymentCard
    {
        return $this->card;
    }
}
