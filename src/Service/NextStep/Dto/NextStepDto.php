<?php

declare(strict_types=1);

namespace App\Service\NextStep\Dto;

final readonly class NextStepDto
{
    private function __construct(
        public string $requestId,
        public int $chargeId,
        public string $method,
        public string $content,
        public int $used,
    ) {
    }

    public static function create(
        string $requestId,
        int $chargeId,
        string $method,
        string $content,
        int $used
    ): self {
        return new self($requestId, $chargeId, $method, $content, $used);
    }
}
