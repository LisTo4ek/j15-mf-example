<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use OpenApi\Attributes as OA;

final class OACheckoutIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'checkout_id',
            description: 'With checkout id',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'uuid'),
        );
    }
}
