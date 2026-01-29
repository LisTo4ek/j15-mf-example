<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Tp;

use App\Domain\Dto\TransactionDto;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;

class TpTransactionBuilder
{
    public function fromResult(
        TransactionType $type,
        float $amount,
        TpResultDto $result,
    ): TransactionDto {
        $status = match ($result->code) {
            TpPaymentCode::SUCCESS, TpPaymentCode::MANUAL_REVIEW => TransactionStatus::SUCCESS,
            TpPaymentCode::REJECTED => TransactionStatus::FAILED,
            TpPaymentCode::PENDING => $type->isAuthorization()
                ? TransactionStatus::INCOMPLETE
                : TransactionStatus::PENDING,
        };

        return new TransactionDto(
            $type,
            $status,
            $result->amount ?? $amount,
            $result->providerRefId,
            $status->isFailed() ? $result->declineReason : '',
            $result->timestamp,
        );
    }
}
