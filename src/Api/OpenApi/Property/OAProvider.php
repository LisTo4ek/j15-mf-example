<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\Provider;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OAProvider extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Payment provider.',
            type: 'string',
            enum: Provider::cases(),
            example: 'stripe',
        );
    }
}
