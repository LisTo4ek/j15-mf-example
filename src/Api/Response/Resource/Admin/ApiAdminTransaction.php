<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OAProvider;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use JMS\Serializer\Annotation as JMS;

readonly class ApiAdminTransaction
{
    public function __construct(
        public int $id,
        #[JMS\Type('enum')]
        public TransactionType $type,
        #[JMS\Type('enum')]
        public TransactionStatus $status,
        #[OAProvider]
        #[JMS\Type('enum')]
        public Provider $provider,
        public ?string $providerRefId,
        public int $amount,
        public ?string $declineReason,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $processedAt,
    ) {
    }
}
