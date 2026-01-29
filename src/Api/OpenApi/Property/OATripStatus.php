<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\TripStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OATripStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Checkout trip status.',
            type: 'string',
            enum: TripStatus::cases(),
            example: 'finished',
        );
    }
}
