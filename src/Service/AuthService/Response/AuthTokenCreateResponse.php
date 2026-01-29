<?php

declare(strict_types=1);

namespace App\Service\AuthService\Response;

use App\Service\Provider\Response\ProviderResponseInterface;
use Symfony\Component\Validator\Constraints as Assert;

class AuthTokenCreateResponse implements ProviderResponseInterface
{
    #[Assert\NotBlank]
    protected ?string $accessToken = null;

    #[Assert\NotBlank]
    protected ?string $tokenType = null;

    #[Assert\NotBlank]
    protected ?int $expiresIn = null;

    protected ?string $ownerId = null;

    public function getAccessToken(): string
    {
        return $this->accessToken ?? '';
    }

    public function getTokenType(): string
    {
        return $this->tokenType ?? '';
    }

    public function getExpiresIn(): int
    {
        return $this->expiresIn ?? 0;
    }

    public function getOwnerId(): ?string
    {
        return $this->ownerId;
    }
}
