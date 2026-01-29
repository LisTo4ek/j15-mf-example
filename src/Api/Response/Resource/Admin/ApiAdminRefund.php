<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

use App\Api\OpenApi\Property\OAProvider;
use App\Api\OpenApi\Property\OARefundStatus;
use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

final readonly class ApiAdminRefund
{
    public function __construct(
        #[OA\Property(description: 'Refund id.')]
        #[JMS\Type('string')]
        public Uuid $id,
        #[OA\Property(description: 'Refund checkout id.')]
        #[JMS\Type('string')]
        public Uuid $checkoutId,
        #[OA\Property(description: 'Refund charge id.')]
        public int $chargeId,
        #[OARefundStatus]
        #[JMS\Type('enum')]
        public RefundStatus $status,
        #[OA\Property(description: 'Refund amount.')]
        public int $amount,
        #[OAProvider]
        #[JMS\Type('enum')]
        public Provider $provider,
        #[OA\Property(description: 'Refund provider id.')]
        public ?string $providerRefId,
        #[OA\Property(description: 'Refund created at.', type: 'string', format: 'date-time')]
        #[JMS\Type("DateTimeInterface<'Y-m-d\TH:i:sP'>")]
        public \DateTimeInterface $createdAt,
        #[OA\Property(description: 'Refund updated at.', type: 'string', format: 'date-time')]
        #[JMS\Type("DateTimeInterface<'Y-m-d\TH:i:sP'>")]
        public \DateTimeInterface $updatedAt,
    ) {
    }
}
