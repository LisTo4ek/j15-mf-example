<?php

declare(strict_types=1);

namespace App\Service\UserService\Response;

use App\Service\Provider\Response\ProviderResponseInterface;
use Symfony\Component\Validator\Constraints as Assert;

class UserProfileResponse implements ProviderResponseInterface
{
    public function __construct(
        #[Assert\NotBlank]
        protected ?string $id = null,
        #[Assert\NotBlank]
        protected ?string $email = null,
        protected ?string $userName = null,
        protected ?bool $isActive = null,
        protected ?string $firstName = null,
        protected ?string $lastName = null,
        protected ?bool $twoFactorAuth = null,
    ) {
    }

    public function getId(): string
    {
        return $this->id ?? '';
    }

    public function getEmail(): string
    {
        return $this->email ?? '';
    }

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function getIsActive(): bool
    {
        return $this->isActive ?? false;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function getTwoFactorAuth(): bool
    {
        return $this->twoFactorAuth ?? false;
    }
}
