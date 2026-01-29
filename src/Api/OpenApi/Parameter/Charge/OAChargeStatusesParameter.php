<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use App\Entity\Enum\CheckoutChargeStatus;
use OpenApi\Attributes as OA;

final class OAChargeStatusesParameter extends OA\Parameter
{
    /**
     * @param array<string>|null $statuses
     */
    public function __construct(
        ?string $description = 'With Charge statuses',
        ?array $statuses = null,
    ) {
        parent::__construct(
            name: 'charge_statuses[]',
            description: $description,
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: $statuses ?? CheckoutChargeStatus::getValues()),
            ),
        );
    }
}
