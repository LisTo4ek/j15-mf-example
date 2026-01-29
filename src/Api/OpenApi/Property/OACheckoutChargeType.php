<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CheckoutChargeType;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACheckoutChargeType extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Checkout charge type',
            type: 'string',
            enum: CheckoutChargeType::cases(),
            example: 'PAYMENT',
        );
    }
}
