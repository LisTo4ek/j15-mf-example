<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\ClientVerificationStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OAClientVerificationStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Client verification status.',
            type: 'string',
            enum: ClientVerificationStatus::cases(),
            example: 'PENDING',
        );
    }
}
