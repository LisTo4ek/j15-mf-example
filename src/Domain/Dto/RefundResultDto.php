<?php

declare(strict_types=1);

namespace App\Domain\Dto;

use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

final readonly class RefundResultDto extends ChargeDto
{
    public static function fail(float $amount, string $reason): self
    {
        $transaction = new TransactionDto(
            type: TransactionType::REFUND,
            status: TransactionStatus::FAILED,
            amount: $amount,
            declineReason: $reason,
        );

        return RefundResultDto::create([$transaction]);
    }
}
