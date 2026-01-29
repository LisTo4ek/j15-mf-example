<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\NetBanx;

use App\Entity\Enum\TransactionStatus;
use App\Provider\NetBanx\Response\NetBanxStatus;

abstract class NetBanxStatusMatcher
{
    public static function matchStatus(NetBanxStatus $status): TransactionStatus
    {
        return match ($status) {
            NetBanxStatus::ACCEPTED => TransactionStatus::SUCCESS,

            NetBanxStatus::DECLINED,
            NetBanxStatus::ERROR,
            NetBanxStatus::NOT_FOUND => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING
        };
    }
}
