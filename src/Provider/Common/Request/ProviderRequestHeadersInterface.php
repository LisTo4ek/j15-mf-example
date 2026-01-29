<?php

declare(strict_types=1);

namespace App\Provider\Common\Request;

interface ProviderRequestHeadersInterface
{
    /**
     * @return array<string, mixed>
     */
    public function getHeaders(): array;
}
