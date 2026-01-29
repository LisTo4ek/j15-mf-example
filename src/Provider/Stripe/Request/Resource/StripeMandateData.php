<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request\Resource;

final readonly class StripeMandateData
{
    private function __construct(
        public string $type,
        public ?string $ip,
        public ?string $userAgent,
    ) {
    }

    public static function create(
        string $type = 'offline',
        ?string $ip = null,
        ?string $userAgent = null,
    ): self {
        return new self($type, $ip, $userAgent);
    }
}
