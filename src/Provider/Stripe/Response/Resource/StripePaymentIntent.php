<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

class StripePaymentIntent
{
    protected string $id = '';

    protected ?StripePaymentIntentMetadata $metadata = null;

    protected string $status = '';

    public function getId(): string
    {
        return $this->id;
    }

    public function getMetadata(): ?StripePaymentIntentMetadata
    {
        return $this->metadata;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
