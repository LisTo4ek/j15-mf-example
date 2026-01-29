<?php

declare(strict_types=1);

namespace App\Service\AuthService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

readonly class AuthConfig
{
    public const string GRANT_TYPE = 'client_credentials';

    public function __construct(
        #[Autowire(env: 'AUTH_SERVICE_URL')]
        public string $host,
        #[\SensitiveParameter]
        #[Autowire(env: 'PS_CLIENT_ID')]
        public string $clientId,
        #[\SensitiveParameter]
        #[Autowire(env: 'PS_CLIENT_SECRET')]
        public string $clientSecret,
    ) {
    }
}
