<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use App\Entity\Enum\PaymentOption;
use OpenApi\Attributes as OA;

final class OAPaymentOptionParameter extends OA\Parameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'payment_options[]',
            description: 'With payment options',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: PaymentOption::getValues()),
            ),
        );
    }
}
