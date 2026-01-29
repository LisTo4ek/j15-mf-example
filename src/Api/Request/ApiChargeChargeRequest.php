<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Validation\ContainsValidEnumValue;
use App\Entity\Enum\Provider;
use JMS\Serializer\Annotation as JMS;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiChargeChargeRequest extends ApiRequest
{
    #[OA\Property(description: 'Return url after complete charge.')]
    #[Assert\Url(requireTld: true)]
    public ?string $returnUrl = null;

    #[OA\Property(description: 'Provider for charge.')]
    #[JMS\Groups(['admin'])]
    #[ContainsValidEnumValue(Provider::class)]
    public ?string $provider = null;
}
