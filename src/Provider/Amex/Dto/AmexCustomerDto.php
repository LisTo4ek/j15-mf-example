<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

final readonly class AmexCustomerDto
{
    public function __construct(
        public string $ip,
        public string $userAgent,
    ) {
    }
}
