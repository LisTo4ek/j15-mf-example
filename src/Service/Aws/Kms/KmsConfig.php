<?php

declare(strict_types=1);

namespace App\Service\Aws\Kms;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

readonly class KmsConfig
{
    public function __construct(
        #[\SensitiveParameter]
        #[Autowire(env: 'AWS_KMS_KEY_ID')]
        public string $keyId,
    ) {
    }
}
