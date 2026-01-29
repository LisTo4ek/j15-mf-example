<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Paginator;

use OpenApi\Attributes as OA;

final class OASortByRequestParameter extends OA\Parameter
{
    public function __construct(
        OA\Schema $schema = new OA\Schema(type: 'string', default: 'created_at'),
    ) {
        parent::__construct(
            name: 'sort_by',
            description: 'Sort by field',
            in: 'query',
            required: false,
            schema: $schema,
        );
    }
}
