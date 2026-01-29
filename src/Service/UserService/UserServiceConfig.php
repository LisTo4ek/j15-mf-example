<?php

declare(strict_types=1);

namespace App\Service\UserService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

readonly class UserServiceConfig
{
    public function __construct(
        #[Autowire(env: 'USER_SERVICE_URL')]
        public string $host,
    ) {
    }
}
