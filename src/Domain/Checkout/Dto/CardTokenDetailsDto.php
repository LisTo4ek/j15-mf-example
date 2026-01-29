<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class CardTokenDetailsDto
{
    private function __construct(
        public string $token,
        public ?string $cvv,
    ) {
    }

    public static function create(
        string $token,
        ?string $cvv = null,
    ): self {
        return new self($token, $cvv);
    }
}
