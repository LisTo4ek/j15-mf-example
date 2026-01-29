<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

readonly class ApiAdminContact
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
    ) {
    }
}
