<?php

declare(strict_types=1);

namespace App\Domain\Points\Message;

use App\MessageBus\MessageInterface;

final readonly class PointsGetListMessage implements MessageInterface
{
    private function __construct(
        public ?int $active,
        public int $limit,
        public int $offset,
        public string $sortBy,
        public int $sortDir,
    ) {
    }

    public static function create(
        ?int $active,
        int $limit,
        int $offset,
        string $sortBy = 'type',
        int $sortDir = 0,
    ): self {
        return new self(
            $active,
            $limit,
            $offset,
            $sortBy,
            $sortDir,
        );
    }
}
