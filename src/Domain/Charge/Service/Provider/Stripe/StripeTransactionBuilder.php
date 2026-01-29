<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Stripe;

use App\Domain\Dto\TransactionDto;
use App\Domain\Helper\Money;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Stripe\Dto\StripeCancelResultDto;
use App\Provider\Stripe\Dto\StripeCaptureResultDto;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeRefundDto;
use App\Provider\Stripe\Dto\StripeResultDto;
use App\Provider\Stripe\Dto\StripeTransactionStatus;

class StripeTransactionBuilder
{
    public function __construct(
        private readonly StripeStatusMatcher $statusMatcher,
    ) {
    }

    public function byVoid(StripeCancelResultDto $result): TransactionDto
    {
        if ($result->status === StripeTransactionStatus::SUCCEEDED && $result->paymentIntentStatus) {
            $status = $this->statusMatcher->voidStatus($result->paymentIntentStatus);
        } elseif ($result->status === StripeTransactionStatus::FAILED) {
            $status = TransactionStatus::FAILED;
        } else {
            $status = TransactionStatus::PENDING;
        }

        $amount = $result->amount > 0
            ? Money::toFloat($result->amount)
            : null;

        return new TransactionDto(
            TransactionType::VOID,
            $status,
            $amount,
            $result->refundId ?? $result->paymentIntentId,
            $result->declineReason,
            $result->created,
        );
    }

    public function byCapture(StripeCaptureResultDto $result): TransactionDto
    {
        if ($result->status === StripeTransactionStatus::SUCCEEDED && $result->paymentIntentStatus) {
            $status = $this->statusMatcher->captureStatus($result->paymentIntentStatus);
        } elseif ($result->status === StripeTransactionStatus::FAILED) {
            $status = TransactionStatus::FAILED;
        } else {
            $status = TransactionStatus::PENDING;
        }

        $amount = $result->amount > 0
            ? Money::toFloat($result->amount)
            : null;

        return new TransactionDto(
            TransactionType::CAPTURE,
            $status,
            $amount,
            $result->transactionId,
            $result->declineReason,
        );
    }

    public function transactionByPayment(
        TransactionType $type,
        float $amount,
        StripeResultDto $result,
    ): ?TransactionDto {
        switch ($type) {
            case TransactionType::AUTHORIZATION:
                $status = $this->statusMatcher->authorizationStatus($result->status);
                $amount = $result->amount ?? $amount;
                $created = $result->created;
                break;
            case TransactionType::CAPTURE:
                $status = $this->statusMatcher->captureStatus($result->status);
                $amount = $result->amountCaptured ?? $amount;
                $created = null; // We don't have the created date for CAPTURE transactions
                $transactionId = $result->captureTransactionId;
                break;
            default:
                return null;
        }

        return new TransactionDto(
            $type,
            $status,
            $amount,
            $transactionId ?? $result->id,
            $result->declineReason,
            $created,
        );
    }

    /**
     * @return array<TransactionDto>
     */
    public function transactionsByResult(
        float $amount,
        StripeResultDto $result,
    ): array {
        $types = match ($result->status) {
            StripePaymentIntentStatus::FAILED,
            StripePaymentIntentStatus::CANCELED,
            StripePaymentIntentStatus::REQUIRES_ACTION,
            StripePaymentIntentStatus::REQUIRES_CONFIRMATION,
            StripePaymentIntentStatus::REQUIRES_CAPTURE, => [
                TransactionType::AUTHORIZATION,
            ],

            StripePaymentIntentStatus::SUCCEEDED, => [
                TransactionType::AUTHORIZATION,
                TransactionType::CAPTURE,
            ],

            default => [],
        };

        $transactions = \array_map(
            fn(TransactionType $type) => $this->transactionByPayment($type, $amount, $result),
            $types,
        );

        foreach (($result->refunds ?? []) as $stripeRefund) {
            $transactions[] = $this->transactionByRefund($amount, $result, $stripeRefund);
        }

        return $transactions;
    }

    private function transactionByRefund(
        float $amount,
        StripeResultDto $result,
        StripeRefundDto $refundDto,
    ): TransactionDto {
        $status = $this->statusMatcher->transactionStatus($refundDto->status);
        $chAmount = Money::toInt($amount);

        if ($refundDto->amount === $chAmount && $result->status === StripePaymentIntentStatus::CANCELED) {
            $type = TransactionType::VOID;
        } elseif ($result->status === StripePaymentIntentStatus::SUCCEEDED) {
            $type = TransactionType::REFUND;
        } else {
            $type = $refundDto->amount === $chAmount
                ? TransactionType::VOID
                : TransactionType::REFUND;
            $status = TransactionStatus::PENDING;
        }

        return new TransactionDto(
            $type,
            $status,
            Money::toFloat($refundDto->amount),
            $refundDto->id,
            null,
            $refundDto->created,
        );
    }
}
