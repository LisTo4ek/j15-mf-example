<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter;

use App\Entity\Enum\Currency;
use OpenApi\Attributes as OA;

final class OACurrencyParameter extends OA\Parameter
{
    /**
     * @param array<string>|null $currencies
     */
    public function __construct(
        ?array $currencies = null,
    ) {
        parent::__construct(
            name: 'currency',
            description: 'With currency ISO 4217 code',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'string',
                enum: $currencies ?? Currency::getValues(),
            ),
        );
    }
}
