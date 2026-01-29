<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class ApiContact
{
    #[Assert\NotBlank]
    public ?string $name = null;

    #[Assert\NotBlank]
    public ?string $phone = null;

    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;
}
