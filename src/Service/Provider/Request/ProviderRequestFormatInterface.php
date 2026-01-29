<?php

declare(strict_types=1);

namespace App\Service\Provider\Request;

interface ProviderRequestFormatInterface
{
    public function getFormat(): string;
}
