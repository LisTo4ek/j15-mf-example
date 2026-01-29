<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\Currency;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACurrency extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'ISO 4217:2015 3-letters currency code.',
            type: 'string',
            enum: Currency::cases(),
            example: 'USD',
        );
    }
}
