<?php

declare(strict_types=1);

namespace App\Service\IpService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class IpServiceConfig
{
    public function __construct(
        #[Autowire(env: 'IP_SERVICE_URL')]
        public string $host,
        #[\SensitiveParameter]
        #[Autowire(env: 'IP_SERVICE_ACCESS_KEY')]
        public string $accessKey,
    ) {
    }
}
