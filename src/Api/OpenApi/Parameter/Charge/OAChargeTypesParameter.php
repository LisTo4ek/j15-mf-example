<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use App\Entity\Enum\CheckoutChargeType;
use OpenApi\Attributes as OA;

final class OAChargeTypesParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'charge_types[]',
            description: 'With charge types',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: CheckoutChargeType::getValues()),
            ),
        );
    }
}
