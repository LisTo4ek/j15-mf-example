<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use App\Entity\Enum\CheckoutFlowType;
use OpenApi\Attributes as OA;

final class OAFlowTypeParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'flow_type',
            description: 'With flow type',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'string',
                enum: CheckoutFlowType::getValues(),
            ),
        );
    }
}
