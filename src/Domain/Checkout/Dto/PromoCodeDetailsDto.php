<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class PromoCodeDetailsDto
{
    private function __construct(
        public string $code,
    ) {
    }

    public static function create(
        string $code,
    ): self {
        return new self($code);
    }
}
