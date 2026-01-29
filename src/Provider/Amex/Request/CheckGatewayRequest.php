<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

final class CheckGatewayRequest extends AmexRequest
{
    private function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }
}
