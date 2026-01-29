<?php

declare(strict_types=1);

namespace App\Service\Provider\Request;

interface ProviderRequestHeadersInterface
{
    /**
     * @return array<string, string>
     */
    public function getHeaders(): array;
}
