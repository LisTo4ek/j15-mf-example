<?php

declare(strict_types=1);

namespace App\Service\GeoService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class GeoServiceConfig
{
    public function __construct(
        #[Autowire(env: 'GEO_SERVICE_URL')]
        public string $host,
    ) {
    }
}
