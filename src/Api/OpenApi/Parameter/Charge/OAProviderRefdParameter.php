<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use OpenApi\Attributes as OA;

final class OAProviderRefdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'provider_ref_id',
            description: 'With provider reference id',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'string'),
        );
    }
}
