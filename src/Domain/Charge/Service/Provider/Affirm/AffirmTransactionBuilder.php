<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Affirm;

use App\Domain\Dto\TransactionDto;
use App\Domain\Helper\Money;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Affirm\Dto\AffirmChargeDto;
use App\Provider\Affirm\Dto\AffirmErrorDto;
use App\Provider\Affirm\Dto\AffirmTransactionDto;
use App\Provider\Affirm\Enum\AffirmStatus;
use App\Provider\Affirm\Enum\AffirmTransactionType;

class AffirmTransactionBuilder
{
    /**
     * @return array<TransactionDto>
     */
    public function build(
        AffirmChargeDto|AffirmTransactionDto|AffirmErrorDto $dto,
        ?TransactionType $type,
        ?string $chargeId,
    ): array {
        return match (true) {
            $dto instanceof AffirmChargeDto => $this->buildFromCharge($dto),
            $dto instanceof AffirmTransactionDto => $this->buildFromTransaction($dto, $chargeId),
            $dto instanceof AffirmErrorDto => $this->buildFromError($dto, $type),
        };
    }

    /**
     * @return array<TransactionDto>
     */
    private function buildFromError(AffirmErrorDto $dto, ?TransactionType $type): array
    {
        if ($type === null) {
            return [];
        }

        return [
            new TransactionDto(
                type: $type,
                status: $dto->failed ? TransactionStatus::FAILED : TransactionStatus::PENDING,
                declineReason: $dto->message,
            ),
        ];
    }

    /**
     * @return array<TransactionDto>
     */
    private function buildFromCharge(AffirmChargeDto $dto): array
    {
        $types = self::matchTypesByStatus($dto->status);

        $transactions = [];
        foreach ($types as $type) {
            $status = self::matchStatus($type, $dto->status);
            $amount = $type === TransactionType::REFUND
                ? Money::toFloat($dto->refundedAmount)
                : Money::toFloat($dto->amount);

            $transactions[] = new TransactionDto(
                type: $type,
                status: $status,
                amount: $amount,
                providerRefId: $dto->id,
            );
        }

        return $transactions;
    }

    /**
     * @return array<TransactionDto>
     */
    private function buildFromTransaction(AffirmTransactionDto $dto, string $chargeId): array
    {
        $type = self::matchType($dto->type);
        if ($type === null) {
            return [];
        }

        return [
            new TransactionDto(
                type: $type,
                status: TransactionStatus::SUCCESS,
                amount: $dto->amount !== null ? Money::toFloat($dto->amount) : null,
                providerRefId: $chargeId,
                processedAt: $dto->createdAt,
            ),
        ];
    }

    private static function matchType(AffirmTransactionType $affirmTransactionType): ?TransactionType
    {
        return match ($affirmTransactionType) {
            AffirmTransactionType::AUTH => TransactionType::AUTHORIZATION,
            AffirmTransactionType::CAPTURE => TransactionType::CAPTURE,
            AffirmTransactionType::VOID => TransactionType::VOID,
            AffirmTransactionType::REFUND => TransactionType::REFUND,
            default => null,
        };
    }

    private static function matchStatus(TransactionType $type, ?AffirmStatus $affirmStatus): TransactionStatus
    {
        if ($affirmStatus === null) {
            return TransactionStatus::SUCCESS;
        }

        return match ($type) {
            TransactionType::AUTHORIZATION => AffirmStatusMapper::authorizationStatus($affirmStatus),
            TransactionType::CAPTURE => AffirmStatusMapper::captureStatus($affirmStatus),
            TransactionType::VOID => AffirmStatusMapper::voidStatus($affirmStatus),
            TransactionType::REFUND => AffirmStatusMapper::refundStatus($affirmStatus),
            default => TransactionStatus::PENDING,
        };
    }

    /**
     * @param AffirmStatus $affirmStatus
     *
     * @return array<TransactionType>
     */
    private static function matchTypesByStatus(AffirmStatus $affirmStatus): array
    {
        return match ($affirmStatus) {
            AffirmStatus::AUTHORIZED,
            AffirmStatus::AUTH_EXPIRED,
            AffirmStatus::EXPIRED_AUTHORIZATION,
            => [TransactionType::AUTHORIZATION],

            AffirmStatus::CAPTURED,
            AffirmStatus::PARTIALLY_CAPTURED,
            => [TransactionType::AUTHORIZATION, TransactionType::CAPTURE],

            AffirmStatus::VOIDED,
            => [TransactionType::AUTHORIZATION, TransactionType::VOID],

            AffirmStatus::REFUNDED,
            AffirmStatus::PARTIALLY_REFUNDED,
            => [TransactionType::AUTHORIZATION, TransactionType::CAPTURE, TransactionType::REFUND],

            default => [],
        };
    }
}
