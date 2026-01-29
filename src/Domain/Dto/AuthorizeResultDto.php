<?php

declare(strict_types=1);

namespace App\Domain\Dto;

use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

final readonly class AuthorizeResultDto extends ChargeDto
{
    public static function fail(float $amount, string $reason): self
    {
        return AuthorizeResultDto::create([
            new TransactionDto(
                type: TransactionType::AUTHORIZATION,
                status: TransactionStatus::FAILED,
                amount: $amount,
                declineReason: $reason,
            ),
        ]);
    }
}
