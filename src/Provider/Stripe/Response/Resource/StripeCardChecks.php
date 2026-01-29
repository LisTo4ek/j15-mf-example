<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

class StripeCardChecks
{
    #[JMS\SerializedName('address_line1_check')]
    protected ?string $addressLine1Check = null;

    #[JMS\SerializedName('address_postal_code_check')]
    protected ?string $addressPostalCodeCheck = null;

    #[JMS\SerializedName('cvc_check')]
    protected ?string $cvcCheck = null;

    public function getAddressLine1Check(): ?string
    {
        return $this->addressLine1Check;
    }

    public function getAddressPostalCodeCheck(): ?string
    {
        return $this->addressPostalCodeCheck;
    }

    public function getCvcCheck(): ?string
    {
        return $this->cvcCheck;
    }
}
