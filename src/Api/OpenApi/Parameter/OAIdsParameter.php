<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OAIdsParameter extends OA\Parameter
{
    public function __construct(
        ?string $description = null,
    ) {
        parent::__construct(
            name: 'ids[]',
            description: $description,
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string')),
        );
    }
}
