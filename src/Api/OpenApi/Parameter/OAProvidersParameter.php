<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use App\Entity\Enum\Provider;
use OpenApi\Attributes as OA;

final class OAProvidersParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'providers[]',
            description: 'With providers',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: Provider::getValues()),
            ),
        );
    }
}
