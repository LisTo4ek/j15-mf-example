<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OADateFromParameter extends OA\Parameter
{
    public function __construct(
        ?string $description = null,
        ?bool $deprecated = false
    ) {
        parent::__construct(
            name: 'date_from',
            description: $description,
            in: 'query',
            required: false,
            deprecated: $deprecated,
            schema: new OA\Schema(type: 'string', format: 'Y-m-d'),
        );
    }
}
