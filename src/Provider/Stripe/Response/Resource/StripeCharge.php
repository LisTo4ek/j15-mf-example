<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

final class StripeCharge
{
    protected ?string $id = null;

    protected ?int $amount = null;

    #[JMS\SerializedName('amount_captured')]
    protected ?int $amountCaptured = null;

    protected ?string $status = null;

    protected ?bool $paid = null;

    protected ?bool $captured = null;

    protected ?bool $refunded = null;

    #[JMS\SerializedName('payment_intent')]
    protected ?string $paymentIntent = null;

    #[JMS\SerializedName('payment_method')]
    protected ?string $paymentMethod = null;

    #[JMS\SerializedName('payment_method_details')]
    protected ?StripePaymentMethodDetails $paymentMethodDetails = null;

    protected ?StripeRefunds $refunds = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getAmountCaptured(): ?int
    {
        return $this->amountCaptured;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getPaymentIntent(): ?string
    {
        return $this->paymentIntent;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function getPaymentMethodDetails(): ?StripePaymentMethodDetails
    {
        return $this->paymentMethodDetails;
    }

    public function getRefunds(): ?StripeRefunds
    {
        return $this->refunds;
    }

    public function isPaid(): ?bool
    {
        return $this->paid;
    }

    public function isCaptured(): ?bool
    {
        return $this->captured;
    }

    public function isRefunded(): ?bool
    {
        return $this->refunded;
    }
}
