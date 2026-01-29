<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class StripePaymentCard
{
    private function __construct(
        #[Assert\NotBlank]
        protected string $number,
        #[Assert\NotBlank]
        protected string $expiryMonth,
        #[Assert\NotBlank]
        protected string $expiryYear,
        #[Assert\NotBlank]
        protected string $cvv,
        #[Assert\NotBlank]
        protected ?string $firstName,
        #[Assert\NotBlank]
        protected ?string $lastName,
        protected ?string $email,
        protected ?string $billingPostcode,
        protected ?string $billingAddress1,
        protected ?string $billingAddress2,
        #[Assert\Length(exactly: 2)]
        protected ?string $billingCountry,
        protected ?string $billingCity,
        protected ?string $billingState,
    ) {
    }

    public static function create(
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $email = null,
        ?string $billingPostcode = null,
        ?string $billingAddress1 = null,
        ?string $billingAddress2 = null,
        ?string $billingCountry = null,
        ?string $billingCity = null,
        ?string $billingState = null,
    ): self {
        return new self(
            $number,
            $expiryMonth,
            $expiryYear,
            $cvv,
            $firstName,
            $lastName,
            $email,
            $billingPostcode,
            $billingAddress1,
            $billingAddress2,
            $billingCountry,
            $billingCity,
            $billingState
        );
    }
}
