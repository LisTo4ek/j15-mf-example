<?php

declare(strict_types=1);

namespace App\Service\AuthService\Request;

use App\Service\AuthService\Response\AuthTokenCreateResponse;
use App\Service\Provider\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Constraints as Assert;

class AuthTokenCreateRequest implements ProviderRequestInterface
{
    public function __construct(
        #[Assert\NotBlank]
        protected string $grantType,
        #[Assert\NotBlank]
        #[\SensitiveParameter]
        protected string $clientId,
        #[Assert\NotBlank]
        #[\SensitiveParameter]
        protected string $clientSecret,
    ) {
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return '/api/v2/oauth/tokens';
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return AuthTokenCreateResponse::class;
    }
}
