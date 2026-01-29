<?php

declare(strict_types=1);

namespace App\Service\AuthService\Response;

use App\Service\AuthService\Response\Resource\AuthScope;
use App\Service\Provider\Response\ProviderResponseInterface;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class AuthTokenInfoResponse implements ProviderResponseInterface
{
    #[Assert\NotBlank]
    protected ?string $accessToken = null;

    protected ?string $ownerId = null;

    protected ?string $ownerType = null;

    #[Assert\NotBlank]
    protected ?string $clientId = null;

    /** @var array<AuthScope>|null */
    #[JMS\Type('array<' . AuthScope::class . '>')]
    #[Assert\Valid]
    protected ?array $scopes = null;

    #[Assert\NotBlank]
    #[JMS\SerializedName('expires_in')]
    protected ?int $expiresIn = null;

    public function getAccessToken(): string
    {
        return $this->accessToken ?? '';
    }

    public function getOwnerId(): ?string
    {
        return $this->ownerId;
    }

    public function getOwnerType(): ?string
    {
        return $this->ownerType;
    }

    public function getClientId(): string
    {
        return $this->clientId ?? '';
    }

    /**
     * @return array<AuthScope>
     */
    public function getScopes(): array
    {
        return $this->scopes ?? [];
    }

    public function getExpiresIn(): int
    {
        return $this->expiresIn ?? 0;
    }
}
