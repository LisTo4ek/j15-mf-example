<?php

declare(strict_types=1);

namespace App\Provider\Amex\Enum;

enum AmexResultType: string
{
    case SUCCESS = 'SUCCESS';
    case PENDING = 'PENDING';
    case FAILURE = 'FAILURE';

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isFailure(): bool
    {
        return $this === self::FAILURE;
    }
}
