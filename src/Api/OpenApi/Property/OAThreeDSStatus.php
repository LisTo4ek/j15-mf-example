<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\ThreeDSecureStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OAThreeDSStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: '3D secure status.',
            type: 'string',
            enum: ThreeDSecureStatus::cases(),
            example: 'AUTHENTICATED',
        );
    }
}
