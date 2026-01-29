<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use OpenApi\Attributes as OA;

final class OATripIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'trip_id',
            description: 'With trip id',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'uuid'),
        );
    }
}
