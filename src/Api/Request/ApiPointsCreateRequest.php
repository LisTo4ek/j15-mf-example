<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\OpenApi\Property\OAActive;
use App\Api\OpenApi\Property\OACurrency;
use App\Api\Validation\ContainsValidEnumValue;
use App\Entity\Enum\Currency;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiPointsCreateRequest extends ApiRequest
{
    #[OA\Property(description: 'External reference, f.i.: ticket id')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    #[Assert\Regex(pattern: '/^[a-z_]*$/')]
    public ?string $type = null;

    #[OA\Property(description: 'Minimal amount of points')]
    #[Assert\NotBlank]
    #[Assert\Range(min: 1, max: 4294967295)]
    public ?int $minAmount = null;

    #[OA\Property(description: 'Maximal amount of points')]
    #[Assert\NotBlank]
    #[Assert\Range(min: 1, max: 4294967295)]
    public ?int $maxAmount = null;

    #[OA\Property(description: 'Rate of exchange')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Assert\LessThanOrEqual(100)]
    public ?float $rate = null;

    #[OACurrency]
    #[Assert\NotBlank]
    #[ContainsValidEnumValue(enumClass: Currency::class)]
    public ?string $currency = null;

    #[OAActive]
    #[Assert\NotNull]
    public ?bool $active = null;
}
