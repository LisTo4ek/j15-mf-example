<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request\Resource;

final class PaymentCard extends \App\Provider\Common\Request\Resource\PaymentCard
{
    private function __construct(
        ?string $firstName,
        ?string $lastName,
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        protected ?string $billingPostcode,
        protected ?string $billingAddress1,
        protected ?string $billingAddress2,
        protected ?string $billingCity,
        protected ?string $billingCountry,
        protected ?string $billingState,
        protected ?string $billingCompany,
        protected ?string $email,
    ) {
        parent::__construct(
            $firstName,
            $lastName,
            $number,
            $expiryMonth,
            $expiryYear,
            $cvv,
        );
    }

    public static function create(
        ?string $firstName,
        ?string $lastName,
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        ?string $billingPostcode = null,
        ?string $billingAddress1 = null,
        ?string $billingAddress2 = null,
        ?string $billingCity = null,
        ?string $billingCountry = null,
        ?string $billingState = null,
        ?string $billingCompany = null,
        ?string $email = null,
    ): self {
        return new self(
            $firstName,
            $lastName,
            $number,
            $expiryMonth,
            $expiryYear,
            $cvv,
            $billingPostcode,
            $billingAddress1,
            $billingAddress2,
            $billingCity,
            $billingCountry,
            $billingState,
            $billingCompany,
            $email,
        );
    }
}
