<?php

declare(strict_types=1);

namespace App\Provider\Common\Request;

interface ProviderRequestQueryInterface
{
    /**
     * @return array<string, mixed>|string
     */
    public function getQuery(): array|string;
}
