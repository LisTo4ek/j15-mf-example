<?php

declare(strict_types=1);

namespace App\Service\AuthService\Request;

use App\Service\AuthService\Response\AuthTokenInfoResponse;
use App\Service\Provider\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Constraints as Assert;

class AuthTokenInfoRequest implements ProviderRequestInterface
{
    public function __construct(
        #[Assert\NotBlank]
        protected string $accessToken
    ) {
    }

    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/api/v1/oauth/tokens/info';
    }

    public function getTarget(): int
    {
        return self::TARGET_QUERY;
    }

    public function getResponseClassName(): string
    {
        return AuthTokenInfoResponse::class;
    }
}
