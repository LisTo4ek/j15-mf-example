<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

final readonly class AmexAddressDto
{
    public function __construct(
        public ?string $zip,
        public ?string $line1,
        public ?string $line2,
        public ?string $country,
        public ?string $city,
        public ?string $state,
        public ?string $email,
    ) {
    }
}
