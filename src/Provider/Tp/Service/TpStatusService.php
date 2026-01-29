<?php

declare(strict_types=1);

namespace App\Provider\Tp\Service;

use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Tp\Entity\TpPaymentType;
use App\Provider\Tp\Entity\TpThree3DSecureCode;
use App\Provider\Tp\Response\Resource\TpPayment;

class TpStatusService
{
    public function getThreeDSecureStatus(string|TpThree3DSecureCode $code): ?ThreeDSecureStatus
    {
        $code = $code instanceof TpThree3DSecureCode
            ? $code
            : TpThree3DSecureCode::tryFrom($code);

        return match ($code) {
            TpThree3DSecureCode::AUTHENTICATED_1,
            TpThree3DSecureCode::AUTHENTICATED_2 => ThreeDSecureStatus::AUTHENTICATED,

            TpThree3DSecureCode::ATTEMPT_ACKNOWLEDGED_1,
            TpThree3DSecureCode::ATTEMPT_ACKNOWLEDGED_2 => ThreeDSecureStatus::ATTEMPT_ACKNOWLEDGED,

            TpThree3DSecureCode::FAILED_1,
            TpThree3DSecureCode::FAILED_2 => ThreeDSecureStatus::FAILED,

            default => null,
        };
    }

    public function matchType(TpPayment $payment): ?TransactionType
    {
        $paymentType = TpPaymentType::tryFrom($payment->paymentType ?? '');

        return match ($paymentType) {
            TpPaymentType::PRE_AUTHORIZATION => TransactionType::AUTHORIZATION,
            TpPaymentType::CAPTURE, TpPaymentType::DEBIT => TransactionType::CAPTURE,
            TpPaymentType::REFUND => TransactionType::REFUND,
            TpPaymentType::REVERSAL => TransactionType::VOID,
            default => null,
        };
    }

    public function matchStatus(TpPayment $payment): TransactionStatus
    {
        $paymentType = TpPaymentType::tryFrom($payment->paymentType ?? '');
        $resultCode = $payment->result->code ?? '';

        return match (true) {
            TpResultCodeService::isSuccess($resultCode) => TransactionStatus::SUCCESS,
            TpResultCodeService::isPending($resultCode) => $paymentType?->isPreAuthorization()
                ? TransactionStatus::INCOMPLETE
                : TransactionStatus::PENDING,
            TpResultCodeService::isManualReview($resultCode) => TransactionStatus::PENDING,
            TpResultCodeService::isFailed($resultCode) => TransactionStatus::FAILED,
            default => TransactionStatus::PENDING,
        };
    }
}
