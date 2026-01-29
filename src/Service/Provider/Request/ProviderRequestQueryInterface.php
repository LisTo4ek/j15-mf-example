<?php

declare(strict_types=1);

namespace App\Service\Provider\Request;

interface ProviderRequestQueryInterface
{
    /**
     * @return array<string>|string
     */
    public function getQuery(): array|string;
}
