<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Entity;

enum TpPaymentCode
{
    case SUCCESS;
    case REJECTED;
    case MANUAL_REVIEW;
    case PENDING;

    public function isSuccessful(): bool
    {
        return $this === self::SUCCESS;
    }

    public function isRejected(): bool
    {
        return $this === self::REJECTED;
    }

    public function isManualReview(): bool
    {
        return $this === self::MANUAL_REVIEW;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }
}
