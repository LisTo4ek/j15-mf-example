<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OAReferenceIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'ref_id',
            description: 'With checkout reference id',
            in: 'query',
            required: false,
        );
    }
}
