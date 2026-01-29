<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use OpenApi\Attributes\Property;

#[\Attribute]
final class OAPointsType extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Points type.',
            type: 'string',
            pattern: '/^[a-z_]*$/',
            example: 'amex',
        );
    }
}
