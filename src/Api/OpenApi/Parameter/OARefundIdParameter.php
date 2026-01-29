<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use OpenApi\Attributes as OA;

final class OARefundIdParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'id',
            description: 'Refund id',
            in: 'path',
            required: true,
        );
    }
}
