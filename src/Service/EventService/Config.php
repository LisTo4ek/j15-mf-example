<?php

declare(strict_types=1);

namespace App\Service\EventService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class Config
{
    public function __construct(
        #[Autowire(env: 'EVENT_SERVICE_URL')]
        public readonly string $host,
    ) {
    }
}
