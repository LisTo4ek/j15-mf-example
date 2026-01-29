<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Entity;

enum TpPaymentType: string
{
    case PRE_AUTHORIZATION = 'PA';
    case DEBIT = 'DB';
    case CREDIT = 'CD';
    case REVERSAL = 'RV';
    case CAPTURE = 'CP';
    case REFUND = 'RF';

    public function isPreAuthorization(): bool
    {
        return $this === self::PRE_AUTHORIZATION;
    }

    public function isDebit(): bool
    {
        return $this === self::DEBIT;
    }

    public function isCredit(): bool
    {
        return $this === self::CREDIT;
    }

    public function isReversal(): bool
    {
        return $this === self::REVERSAL;
    }

    public function isCapture(): bool
    {
        return $this === self::CAPTURE;
    }

    public function isRefund(): bool
    {
        return $this === self::REFUND;
    }
}
