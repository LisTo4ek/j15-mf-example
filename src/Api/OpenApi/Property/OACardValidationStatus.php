<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CardValidationStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OACardValidationStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Card validation status.',
            type: 'string',
            enum: CardValidationStatus::cases(),
            example: 'SUCCESS',
        );
    }
}
