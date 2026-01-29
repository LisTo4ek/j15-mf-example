<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use OpenApi\Attributes as OA;

final class OAAmountFromParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'amount_from',
            description: 'With charge amount from',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'float'),
        );
    }
}
