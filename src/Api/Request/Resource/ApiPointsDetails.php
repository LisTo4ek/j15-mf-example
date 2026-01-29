<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\Validation\ContainsExistPoints;
use Symfony\Component\Validator\Constraints as Assert;

class ApiPointsDetails
{
    #[Assert\NotBlank]
    public ?int $quantity = null;

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    #[Assert\Regex(pattern: '/^[a-z_]*$/')]
    #[ContainsExistPoints]
    public ?string $type = null;
}
