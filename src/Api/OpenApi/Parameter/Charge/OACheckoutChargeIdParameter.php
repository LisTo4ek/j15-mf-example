<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use OpenApi\Attributes as OA;

final class OACheckoutChargeIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'charge_id',
            description: 'Checkout charge id',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'integer'),
        );
    }
}
