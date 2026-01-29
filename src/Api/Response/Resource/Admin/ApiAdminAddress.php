<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

readonly class ApiAdminAddress
{
    public function __construct(
        public string $line1,
        public string $line2,
        public string $city,
        public string $country,
        public string $state,
        public string $zip,
    ) {
    }
}
