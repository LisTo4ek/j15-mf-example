<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Validation as ApiAssert;
use App\Api\Validation\ContainsValidEnumValue;
use App\Entity\Enum\Provider;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiAdminRefundCreateRequest extends ApiRequest
{
    #[OA\Property(description: 'Checkout id')]
    #[Assert\Sequentially(
        [
            new Assert\NotBlank(),
            new Assert\Uuid(),
            new ApiAssert\ContainsExistCheckout(),
        ]
    )]
    public ?string $checkoutId = null;

    #[Assert\Sequentially(
        [
            new Assert\Type('digit'),
            new ApiAssert\ContainsExistCharge(),
            new ApiAssert\ContainsChargeBelongCheckout(),
        ]
    )]
    public ?string $chargeId = null;

    #[OA\Property(description: 'Amount for refund.')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    #[Assert\Positive]
    public ?int $amount = null;

    #[OA\Property(
        description: 'Provider for refund.',
        type: 'string',
        enum: ['stripe', 'total_processing', 'affirm', 'net_banx']
    )]
    #[Assert\NotBlank]
    #[ContainsValidEnumValue(Provider::class)]
    public ?string $provider = null;

    #[Assert\Uuid]
    public ?string $idempotencyKey = null;
}
