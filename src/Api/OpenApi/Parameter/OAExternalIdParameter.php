<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OAExternalIdParameter extends OA\Parameter
{
    public function __construct(
        ?bool $deprecated = false,
    ) {
        parent::__construct(
            name: 'external_id',
            description: 'With external id',
            in: 'query',
            required: false,
            deprecated: $deprecated,
        );
    }
}
