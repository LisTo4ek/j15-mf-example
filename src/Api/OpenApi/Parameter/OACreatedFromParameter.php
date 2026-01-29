<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OACreatedFromParameter extends OA\Parameter
{
    public function __construct(
        ?string $description = null,
    ) {
        parent::__construct(
            name: 'created_from',
            description: $description,
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'string', format: 'Y-m-d H:i:s'),
        );
    }
}
