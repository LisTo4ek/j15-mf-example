<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OACustomerExternalIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'customer_external_id',
            description: 'With customer external id',
            in: 'query',
            required: false,
        );
    }
}
