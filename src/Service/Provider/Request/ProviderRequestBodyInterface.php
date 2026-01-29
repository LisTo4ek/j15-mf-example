<?php

declare(strict_types=1);

namespace App\Service\Provider\Request;

interface ProviderRequestBodyInterface
{
    /**
     * @return array<string>|string
     */
    public function getBody(): array|string;
}
