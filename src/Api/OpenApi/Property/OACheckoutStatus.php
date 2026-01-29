<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CheckoutStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACheckoutStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Checkout status.',
            type: 'string',
            enum: CheckoutStatus::cases(),
            example: 'CREATED',
        );
    }
}
