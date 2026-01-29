<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\CheckoutItemType;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OAItemsType extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Item type.',
            type: 'string',
            enum: CheckoutItemType::cases(),
            example: 'CARD',
        );
    }
}
