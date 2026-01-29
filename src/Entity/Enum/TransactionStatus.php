<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum TransactionStatus: string
{
    case CREATED = 'C';
    case INCOMPLETE = 'I';
    case PENDING = 'P';
    case SUCCESS = 'S';
    case FAILED = 'F';

    public function isCreated(): bool
    {
        return $this === self::CREATED;
    }

    public function isIncomplete(): bool
    {
        return $this === self::INCOMPLETE;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }
}
