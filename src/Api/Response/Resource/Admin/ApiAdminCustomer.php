<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

readonly class ApiAdminCustomer
{
    public function __construct(
        public string $externalId,
    ) {
    }
}
