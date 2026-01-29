<?php

declare(strict_types=1);

namespace App\Domain\Points\Message;

use App\Entity\Enum\Currency;
use App\MessageBus\MessageInterface;

final readonly class PointsCreateMessage implements MessageInterface
{
    private function __construct(
        public string $type,
        public int $minAmount,
        public int $maxAmount,
        public float $rate,
        public Currency $currency,
        public bool $active,
    ) {
    }

    public static function create(
        string $type,
        int $minAmount,
        int $maxAmount,
        float $rate,
        Currency $currency,
        bool $active,
    ): self {
        return new self(
            $type,
            $minAmount,
            $maxAmount,
            $rate,
            $currency,
            $active
        );
    }
}
