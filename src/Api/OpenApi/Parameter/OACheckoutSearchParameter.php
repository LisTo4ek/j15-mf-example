<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OACheckoutSearchParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'search',
            description: 'Search parameter',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'string',
                example: 'abc1234',
            ),
        );
    }
}
