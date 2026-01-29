<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class ApiAddress
{
    #[Assert\NotBlank]
    public ?string $line1 = null;

    public ?string $line2 = null;

    #[Assert\NotBlank]
    public ?string $city = null;

    #[Assert\NotBlank]
    public ?string $country = null;

    public ?string $state = null;

    #[Assert\NotBlank]
    public ?string $zip = null;
}
