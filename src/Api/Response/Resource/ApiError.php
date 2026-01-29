<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

readonly class ApiError
{
    /**
     * @param array<string, mixed>|null $details
     */
    public function __construct(
        public string $message = '',
        public ?string $property = null,
        public ?array $details = null,
    ) {
    }
}
