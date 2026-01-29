<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class StripePaymentCard
{
    protected ?string $brand = null;

    #[Assert\Valid]
    protected ?StripeCardChecks $checks = null;

    protected ?string $country = null;

    #[JMS\SerializedName('exp_month')]
    protected int $expMonth = 0;

    #[JMS\SerializedName('exp_year')]
    protected int $expYear = 0;

    protected ?string $fingerprint = null;

    protected ?string $funding = null;

    #[JMS\SerializedName('generated_from')]
    protected ?string $generatedFrom = null;

    protected ?string $last4 = null;

    #[JMS\SerializedName('three_d_secure')]
    protected ?StripeThreeDSecure $threeDSecure = null;

    #[JMS\SerializedName('three_d_secure_usage')]
    protected ?ThreeDSecureUsage $threeDSecureUsage = null;

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function getChecks(): ?StripeCardChecks
    {
        return $this->checks;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function getExpMonth(): int
    {
        return $this->expMonth;
    }

    public function getExpYear(): int
    {
        return $this->expYear;
    }

    public function getFingerprint(): ?string
    {
        return $this->fingerprint;
    }

    public function getFunding(): ?string
    {
        return $this->funding;
    }

    public function getGeneratedFrom(): ?string
    {
        return $this->generatedFrom;
    }

    public function getLast4(): ?string
    {
        return $this->last4;
    }

    public function getThreeDSecure(): ?StripeThreeDSecure
    {
        return $this->threeDSecure;
    }

    public function getThreeDSecureUsage(): ?ThreeDSecureUsage
    {
        return $this->threeDSecureUsage;
    }
}
