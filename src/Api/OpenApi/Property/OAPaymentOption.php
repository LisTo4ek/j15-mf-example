<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\PaymentOption;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OAPaymentOption extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Payment option.',
            type: 'string',
            enum: PaymentOption::cases(),
            example: 'CARD',
        );
    }
}
