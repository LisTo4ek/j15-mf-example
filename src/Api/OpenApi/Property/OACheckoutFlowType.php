<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CheckoutFlowType;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACheckoutFlowType extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Checkout flow type',
            type: 'string',
            enum: CheckoutFlowType::cases(),
            example: 'online',
        );
    }
}
