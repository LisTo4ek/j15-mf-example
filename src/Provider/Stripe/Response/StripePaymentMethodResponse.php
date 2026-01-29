<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response;

use App\Provider\Stripe\Response\Resource\StripePaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

class StripePaymentMethodResponse extends StripeResponse
{
    #[Assert\NotNull]
    protected ?StripePaymentCard $card = null;

    public function getCard(): StripePaymentCard
    {
        return $this->card;
    }
}
