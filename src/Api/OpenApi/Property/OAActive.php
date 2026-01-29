<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use OpenApi\Attributes\Property;

#[\Attribute]
class OAActive extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Active status of points',
            type: 'integer',
            enum: [0, 1],
            example: 1,
        );
    }
}
