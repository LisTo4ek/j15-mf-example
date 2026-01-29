<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Command;

final readonly class FetchPaymentCommand
{
    private function __construct(
        public string $providerRefId,
        public \DateTimeImmutable $startDate,
        public \DateTimeImmutable $endDate,
    ) {
    }

    public static function create(
        string $providerRefId,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate
    ): self {
        return new self(
            $providerRefId,
            $startDate,
            $endDate
        );
    }
}
