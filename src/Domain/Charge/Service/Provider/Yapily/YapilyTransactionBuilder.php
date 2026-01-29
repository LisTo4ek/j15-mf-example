<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Dto\TransactionDto;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Yapily\Dto\YapilyResultDto;

class YapilyTransactionBuilder
{
    public function __construct(
        private readonly YapilyStatusMapper $statusMapper,
    ) {
    }

    public function fromResult(
        TransactionType $type,
        float $amount,
        YapilyResultDto $result
    ): TransactionDto {
        if ($this->isExpired($result)) {
            return new TransactionDto(
                $type,
                TransactionStatus::FAILED,
                $result->amount ?? $amount,
                $result->paymentRequestId,
                'Authorisation expired',
            );
        }

        $status = $this->statusMapper->matchStatus($result->status, $result->isoStatus);

        return new TransactionDto(
            $type,
            $status,
            $result->amount ?? $amount,
            $result->paymentRequestId,
            $result->declineReason,
            $result->statusUpdateDate,
        );
    }

    private function isExpired(YapilyResultDto $result): bool
    {
        return $result->status === null
            && $result->authorisationExpiresAt
            && $result->authorisationExpiresAt < new \DateTimeImmutable();
    }
}
