<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CheckoutChargeStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACheckoutChargeStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Charge status.',
            type: 'string',
            enum: CheckoutChargeStatus::cases(),
            example: 'CREATED',
        );
    }
}
