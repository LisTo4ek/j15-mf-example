<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Property;

use App\Entity\Enum\RefundStatus;
use OpenApi\Attributes\Property;

#[\Attribute]
final class OARefundStatus extends Property
{
    public function __construct()
    {
        parent::__construct(
            description: 'Refund status.',
            type: 'string',
            enum: RefundStatus::cases(),
            example: 'CREATED',
        );
    }
}
