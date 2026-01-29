<?php

declare(strict_types=1);

namespace App\Service\Provider;

class UserAgentProvider
{
    public function __construct(
        private readonly string $appVersion,
    ) {
    }

    public function getUserAgent(): string
    {
        return \sprintf('BCL-PS/%s', $this->appVersion);
    }
}
