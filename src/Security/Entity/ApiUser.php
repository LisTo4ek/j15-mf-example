<?php

declare(strict_types=1);

namespace App\Security\Entity;

readonly class ApiUser implements ApiUserInterface
{
    /** @param array<int, string> $roles */
    public function __construct(
        #[\SensitiveParameter]
        private string $accessToken,
        #[\SensitiveParameter]
        private string $clientId,
        private array $roles,
    ) {
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * @return array<int, string>
     */
    public function getRoles(): array
    {
        return $this->roles;
    }

    public function eraseCredentials(): void
    {
    }

    public function getUserIdentifier(): string
    {
        return $this->getAccessToken();
    }
}
