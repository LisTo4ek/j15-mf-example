<?php

declare(strict_types=1);

namespace App\Provider\Tp\Response\Resource;

class TpCard
{
    public ?string $bin = null;

    public ?string $last4Digits = null;

    public ?string $holder = null;

    public ?string $expiryMonth = null;

    public ?string $expiryYear = null;
}
