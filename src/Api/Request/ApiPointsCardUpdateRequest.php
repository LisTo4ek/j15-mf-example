<?php

declare(strict_types=1);

namespace App\Api\Request;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

class ApiPointsCardUpdateRequest extends ApiRequest
{
    #[OA\Property(description: 'Points card title')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    public ?string $title = null;
}
