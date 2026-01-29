<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Domain\Dto\TransactionDto;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Dto\AmexTransactionDto;
use App\Provider\Amex\Enum\AmexResultType;
use App\Provider\Amex\Enum\AmexTransactionType;

class AmexTransactionBuilder
{
    public function __construct(
        private readonly AmexTransactionStatusMatcher $statusMatcher,
        private readonly AmexTransactionTypeMatcher $typeMatcher,
    ) {
    }

    public function fromResult(
        TransactionType $type,
        float $amount,
        AmexResultDto $result
    ): TransactionDto {
        $status = match ($type) {
            TransactionType::AUTHENTICATION
            => $this->statusMatcher->authenticationStatus($result->orderStatus),
            TransactionType::AUTHORIZATION
            => $this->statusMatcher->authorizationStatus($result->orderStatus),
            TransactionType::CAPTURE
            => $this->statusMatcher->captureStatus($result->orderStatus),
            TransactionType::VOID, TransactionType::VOID_CAPTURE
            => $this->statusMatcher->voidStatus($result->orderStatus),
            TransactionType::REFUND
            => $this->statusMatcher->refundStatus($result->orderStatus),
        };

        $firstTransaction = $result->transactions[0] ?? null;

        return new TransactionDto(
            $type,
            $status,
            $result->amount ?? $amount,
            $result->providerRefId,
            $result->declineReason,
            $firstTransaction?->processedAt,
        );
    }

    /**
     * @throws \Exception
     */
    public function fromAmexTransaction(AmexTransactionDto $dto): TransactionDto
    {
        $type = $this->typeMatcher->matchType($dto->type);
        $status = $this->matchStatus($dto->type, $dto->result);

        return new TransactionDto(
            $type,
            $status,
            $dto->amount,
            $dto->id,
            $dto->declineReason,
            $dto->processedAt,
        );
    }

    private function matchStatus(
        AmexTransactionType $amexTransactionType,
        AmexResultType $amexResultType
    ): TransactionStatus {
        return match ($amexResultType) {
            AmexResultType::SUCCESS => TransactionStatus::SUCCESS,
            AmexResultType::PENDING => $amexTransactionType->isAuthentication()
                ? TransactionStatus::INCOMPLETE
                : TransactionStatus::PENDING,
            AmexResultType::FAILURE => TransactionStatus::FAILED,
        };
    }
}
