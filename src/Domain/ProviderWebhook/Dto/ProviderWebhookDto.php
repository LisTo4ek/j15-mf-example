<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Dto;

use App\Entity\Enum\ObjectType;

final readonly class ProviderWebhookDto
{
    private function __construct(
        public ?string $externalId,
        public ?string $transactionId,
        public ObjectType $objectType,
        public bool $cancelledByUser,
    ) {
    }

    public static function create(
        ?string $externalId = null,
        ?string $transactionId = null,
        ObjectType $objectType = ObjectType::CHARGE,
        bool $cancelledByUser = false,
    ): self {
        return new self($externalId, $transactionId, $objectType, $cancelledByUser);
    }
}
