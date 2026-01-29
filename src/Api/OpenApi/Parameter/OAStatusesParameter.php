<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use App\Entity\Enum\CheckoutStatus;
use OpenApi\Attributes as OA;

final class OAStatusesParameter extends OA\Parameter
{
    /**
     * @param array<string>|null $statuses
     */
    public function __construct(
        ?string $description = null,
        ?array $statuses = null,
    ) {
        parent::__construct(
            name: 'statuses[]',
            description: $description,
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: $statuses ?? CheckoutStatus::getValues()),
            ),
        );
    }
}
