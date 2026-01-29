<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\OpenApi\Property\OAActive;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiPointsUpdateRequest extends ApiRequest
{
    #[OA\Property(description: 'Minimal amount of points')]
    #[Assert\Range(min: 1, max: 4294967295)]
    public ?int $minAmount = null;

    #[OA\Property(description: 'Maximal amount of points')]
    #[Assert\Range(min: 1, max: 4294967295)]
    public ?int $maxAmount = null;

    #[OA\Property(description: 'Rate of exchange')]
    #[Assert\Positive]
    #[Assert\LessThanOrEqual(100)]
    public ?float $rate = null;

    #[OAActive]
    public ?bool $active = null;
}
