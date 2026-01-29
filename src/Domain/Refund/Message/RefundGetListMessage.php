<?php

declare(strict_types=1);

namespace App\Domain\Refund\Message;

use App\Entity\Enum\RefundStatus;
use App\MessageBus\MessageInterface;
use Symfony\Component\Uid\Uuid;

final readonly class RefundGetListMessage implements MessageInterface
{
    /**
     * @param array<string|Uuid>|null         $ids
     * @param array<string|RefundStatus>|null $statuses
     */
    private function __construct(
        public int $limit,
        public int $offset,
        public string $sortBy,
        public bool $sortDir,
        public ?array $ids,
        public ?array $statuses,
        public ?\DateTimeInterface $dateFrom,
        public ?\DateTimeInterface $dateTo,
        public ?string $customerId,
        public ?string $externalId,
    ) {
    }

    /**
     * @param array<string|Uuid>|null         $ids
     * @param array<string|RefundStatus>|null $statuses
     */
    public static function create(
        int $limit,
        int $offset,
        string $sortBy,
        bool $sortDir,
        ?array $ids = null,
        ?array $statuses = null,
        ?\DateTimeInterface $dateFrom = null,
        ?\DateTimeInterface $dateTo = null,
        ?string $customerId = null,
        ?string $externalId = null,
    ): self {
        return new self(
            $limit,
            $offset,
            $sortBy,
            $sortDir,
            $ids,
            $statuses,
            $dateFrom,
            $dateTo,
            $customerId,
            $externalId
        );
    }
}
