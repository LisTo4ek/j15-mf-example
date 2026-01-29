<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CardBrand;
use OpenApi\Attributes as OA;

#[\Attribute]
final class OACardBrand extends OA\Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Card brand.',
            type: 'string',
            enum: CardBrand::cases(),
            example: 'VI',
        );
    }
}
