<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Paginator;

use OpenApi\Attributes as OA;

final class OAOffsetRequestParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'offset',
            description: 'Start select from',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'integer', default: 0),
        );
    }
}
