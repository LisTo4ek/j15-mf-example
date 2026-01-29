<?php

declare(strict_types=1);

namespace App\Domain\Dto;

final readonly class NextStepDto
{
    private function __construct(
        public string $method,
        public string $content,
        public bool $check3ds,
    ) {
    }

    public static function create(
        string $method,
        string $content,
        bool $check3ds,
    ): self {
        return new self($method, $content, $check3ds);
    }
}
