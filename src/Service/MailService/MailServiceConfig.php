<?php

declare(strict_types=1);

namespace App\Service\MailService;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class MailServiceConfig
{
    public function __construct(
        #[Autowire(env: 'MAIL_SERVICE_HOST')]
        public string $host,
    ) {
    }
}
