<?php

declare(strict_types=1);

namespace App\Service\AuthService\Dto;

readonly class AuthTokenInfoDto
{
    /**
     * @param array<int, string> $scopes
     */
    private function __construct(
        #[\SensitiveParameter]
        public string $accessToken,
        #[\SensitiveParameter]
        public string $clientId,
        public array $scopes,
        public int $ttl,
    ) {
    }

    /**
     * @param array<int, mixed> $scopes
     */
    public static function create(
        #[\SensitiveParameter]
        string $accessToken,
        #[\SensitiveParameter]
        string $clientId,
        array $scopes,
        int $ttl,
    ): self {
        return new self($accessToken, $clientId, $scopes, $ttl);
    }
}
