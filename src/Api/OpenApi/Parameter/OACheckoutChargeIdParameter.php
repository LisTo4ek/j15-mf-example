<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OACheckoutChargeIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'id',
            description: 'Checkout charge id',
            in: 'path',
            required: true,
        );
    }
}
