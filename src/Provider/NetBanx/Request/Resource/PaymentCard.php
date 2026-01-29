<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Request\Resource;

use App\Provider\Common\Request\Resource\PaymentCard as ProviderPaymentCard;

final class PaymentCard extends ProviderPaymentCard
{
    private function __construct(
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        ?string $firstName,
        ?string $lastName,
        protected readonly ?string $billingPostcode,
        protected readonly ?string $billingCountry,
        protected readonly ?string $billingState,
        protected readonly ?string $billingAddress1,
        protected readonly ?string $billingCity,
        protected readonly ?string $shippingPostcode,
    ) {
        parent::__construct($firstName, $lastName, $number, $expiryMonth, $expiryYear, $cvv);
    }

    public static function create(
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $billingPostcode = null,
        ?string $billingCountry = null,
        ?string $billingState = null,
        ?string $line1 = null,
        ?string $city = null
    ): self {
        return new self(
            $number,
            $expiryMonth,
            $expiryYear,
            $cvv,
            $firstName,
            $lastName,
            $billingPostcode,
            $billingCountry,
            $billingState,
            $line1,
            $city,
            $billingPostcode
        );
    }
}
