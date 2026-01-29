<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class AddressDto
{
    public function __construct(
        public string $line1,
        public ?string $line2,
        public string $city,
        public string $country,
        public ?string $state,
        public string $zip,
    ) {
    }
}
