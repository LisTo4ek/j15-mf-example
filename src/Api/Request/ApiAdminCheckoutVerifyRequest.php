<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Validation\ContainsExistPayment;
use App\Api\Validation\ContainsValidEnumValue;
use App\Entity\Enum\Provider;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiAdminCheckoutVerifyRequest extends ApiRequest
{
    #[OA\Property(description: 'Identity payment to verify.')]
    #[ContainsExistPayment]
    public ?int $paymentId = null;

    #[OA\Property(description: 'Return url after complete verify.')]
    #[Assert\Url(requireTld: true)]
    public ?string $returnUrl = null;

    #[OA\Property(description: 'Provider via process verify.')]
    #[ContainsValidEnumValue(Provider::class)]
    public ?string $provider = null;
}
