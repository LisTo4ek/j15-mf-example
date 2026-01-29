<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

readonly class ApiCustomer
{
    public function __construct(
        public string $externalId,
    ) {
    }
}
