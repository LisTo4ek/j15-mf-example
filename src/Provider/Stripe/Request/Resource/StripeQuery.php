<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request\Resource;

final readonly class StripeQuery
{
    /**
     * @param array<string, mixed> $metadata
     */
    private function __construct(
        protected array $metadata,
        protected ?string $status,
    ) {
    }

    /**
     * @param array<string, mixed> $metadata
     */
    public static function create(
        array $metadata,
        ?string $status,
    ): self {
        return new self($metadata, $status);
    }
}
