<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Paginator;

use OpenApi\Attributes as OA;

final class OASortDirRequestParameter extends OA\Parameter
{
    public function __construct(
        OA\Schema $schema = new OA\Schema(description: '0 - ASC, 1 - DESC', type: 'integer', default: 1, enum: [0, 1]),
    ) {
        parent::__construct(
            name: 'sort_dir',
            description: 'Sort direction',
            in: 'query',
            required: false,
            schema: $schema,
        );
    }
}
