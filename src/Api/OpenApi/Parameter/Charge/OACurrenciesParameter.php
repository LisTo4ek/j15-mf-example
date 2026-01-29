<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Parameter\Charge;

use App\Entity\Enum\Currency;
use OpenApi\Attributes as OA;

final class OACurrenciesParameter extends OA\Parameter
{
    /**
     * @param array<string>|null $currencies
     */
    public function __construct(
        ?array $currencies = null,
    ) {
        parent::__construct(
            name: 'currencies',
            description: 'With currencies ISO 4217 code',
            in: 'query',
            required: false,
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Items(type: 'string', enum: $currencies ?? Currency::getValues()),
            ),
        );
    }
}
