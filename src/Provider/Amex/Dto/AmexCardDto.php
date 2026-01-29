<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

final readonly class AmexCardDto
{
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
    ) {
    }
}
