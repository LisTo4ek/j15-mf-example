<?php

declare(strict_types=1);

namespace App\Provider\Common\Request;

interface ProviderRequestBodyInterface
{
    /**
     * @return array<string, mixed>|string
     */
    public function getBody(): array|string;
}
