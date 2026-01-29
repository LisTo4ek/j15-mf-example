<?php

declare(strict_types=1);

namespace App\Service\AuthService\Response\Resource;

use Symfony\Component\Validator\Constraints as Assert;

class AuthScope
{
    #[Assert\NotBlank]
    protected ?string $id = null;

    protected ?string $description = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
