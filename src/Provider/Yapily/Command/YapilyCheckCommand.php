<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Command;

final readonly class YapilyCheckCommand
{
    public function __construct(
        public string $paymentRequestId,
    ) {
    }
}
