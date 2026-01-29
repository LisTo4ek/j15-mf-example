<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\Validation\ContainsCheckoutPaymentCardToken;
use Symfony\Component\Validator\Constraints as Assert;

class ApiCardTokenDetails
{
    #[Assert\NotBlank]
    #[ContainsCheckoutPaymentCardToken]
    public ?string $token = null;

    #[Assert\Type(type: ['digit'])]
    public ?string $cvv = null;
}
