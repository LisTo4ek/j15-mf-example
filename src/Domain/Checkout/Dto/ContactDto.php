<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class ContactDto
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
    ) {
    }
}
