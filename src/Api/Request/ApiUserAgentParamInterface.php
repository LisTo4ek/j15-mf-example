<?php

declare(strict_types=1);

namespace App\Api\Request;

interface ApiUserAgentParamInterface
{
    public function setUserAgent(string $userAgent): void;

    public function getUserAgent(): string;
}
