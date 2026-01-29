<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OACustomerIdParameter extends OA\Parameter
{
    public function __construct(
        ?bool $deprecated = false,
    ) {
        parent::__construct(
            name: 'customer_id',
            description: 'With customer id',
            in: 'query',
            required: false,
            deprecated: $deprecated,
        );
    }
}
