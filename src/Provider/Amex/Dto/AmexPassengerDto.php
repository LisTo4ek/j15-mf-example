<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

final readonly class AmexPassengerDto
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {
    }
}
