<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class ApiCustomer
{
    #[Assert\NotBlank]
    public ?string $externalId = null;
}
