<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Dto;

final readonly class TpCustomerDto
{
    public function __construct(
        public string $ip,
        public string $userAgent,
    ) {
    }
}
