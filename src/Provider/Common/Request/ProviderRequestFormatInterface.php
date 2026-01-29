<?php

declare(strict_types=1);

namespace App\Provider\Common\Request;

interface ProviderRequestFormatInterface
{
    public function getFormat(): string;
}
