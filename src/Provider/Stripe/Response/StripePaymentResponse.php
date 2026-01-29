<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response;

use App\Provider\Stripe\Response\Resource\StripeCharges;
use App\Provider\Stripe\Response\Resource\StripePaymentIntentMetadata;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class StripePaymentResponse extends StripeResponse
{
    #[Assert\NotBlank]
    protected string $status = '';

    protected ?int $amount = null;

    #[JMS\SerializedName('amount_capturable')]
    protected ?int $amountCapturable = null;

    #[JMS\SerializedName('amount_received')]
    protected ?int $amountReceived = null;

    protected ?StripePaymentIntentMetadata $metadata = null;

    protected ?StripeCharges $charges = null;

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getMetadata(): ?StripePaymentIntentMetadata
    {
        return $this->metadata;
    }

    public function getCharges(): ?StripeCharges
    {
        return $this->charges;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getAmountCapturable(): ?int
    {
        return $this->amountCapturable;
    }

    public function getAmountReceived(): ?int
    {
        return $this->amountReceived;
    }
}
