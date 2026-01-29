<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum ClientVerificationStatus: string
{
    case PENDING = 'PENDING';
    case FAILED = 'FAILED';
    case SUCCESS = 'SUCCESS';

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }
}
