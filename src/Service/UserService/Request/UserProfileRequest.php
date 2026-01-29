<?php

declare(strict_types=1);

namespace App\Service\UserService\Request;

use App\Service\Provider\Request\ProviderRequestHeadersInterface;
use App\Service\Provider\Request\ProviderRequestInterface;
use App\Service\UserService\Response\UserProfileResponse;
use Symfony\Component\Validator\Constraints as Assert;

class UserProfileRequest implements ProviderRequestInterface, ProviderRequestHeadersInterface
{
    public function __construct(
        #[Assert\NotBlank]
        protected string $accessToken,
    ) {
    }

    public function getMethod(): string
    {
        return ProviderRequestInterface::METHOD_GET;
    }

    public function getUri(): string
    {
        return '/api/v1/user/profile';
    }

    public function getTarget(): int
    {
        return ProviderRequestInterface::TARGET_NONE;
    }

    public function getResponseClassName(): string
    {
        return UserProfileResponse::class;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->accessToken,
        ];
    }
}
