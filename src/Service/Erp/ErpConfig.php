<?php

declare(strict_types=1);

namespace App\Service\Erp;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

readonly class ErpConfig
{
    public function __construct(
        #[Autowire(env: 'ERP_HOST')]
        public string $host,
    ) {
    }
}
