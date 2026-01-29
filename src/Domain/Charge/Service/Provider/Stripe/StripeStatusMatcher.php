<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Stripe;

use App\Entity\Enum\TransactionStatus;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeTransactionStatus;

class StripeStatusMatcher
{
    public function authorizationStatus(StripePaymentIntentStatus $status): TransactionStatus
    {
        return match ($status) {
            StripePaymentIntentStatus::REQUIRES_CONFIRMATION,
            StripePaymentIntentStatus::REQUIRES_ACTION, => TransactionStatus::INCOMPLETE,

            StripePaymentIntentStatus::REQUIRES_CAPTURE,
            StripePaymentIntentStatus::SUCCEEDED,
            StripePaymentIntentStatus::CANCELED, => TransactionStatus::SUCCESS,

            StripePaymentIntentStatus::FAILED,
            StripePaymentIntentStatus::REQUIRES_PAYMENT_METHOD, => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public function captureStatus(StripePaymentIntentStatus $status): TransactionStatus
    {
        return match ($status) {
            StripePaymentIntentStatus::SUCCEEDED,
            StripePaymentIntentStatus::CANCELED, => TransactionStatus::SUCCESS,

            StripePaymentIntentStatus::REQUIRES_PAYMENT_METHOD,
            StripePaymentIntentStatus::REQUIRES_CAPTURE,
            StripePaymentIntentStatus::REQUIRES_CONFIRMATION,
            StripePaymentIntentStatus::FAILED, => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public function voidStatus(StripePaymentIntentStatus $status): TransactionStatus
    {
        return match ($status) {
            StripePaymentIntentStatus::CANCELED, => TransactionStatus::SUCCESS,

            StripePaymentIntentStatus::REQUIRES_PAYMENT_METHOD,
            StripePaymentIntentStatus::REQUIRES_CAPTURE,
            StripePaymentIntentStatus::REQUIRES_CONFIRMATION,
            StripePaymentIntentStatus::SUCCEEDED,
            StripePaymentIntentStatus::FAILED, => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public function transactionStatus(StripeTransactionStatus $stripeStatus): TransactionStatus
    {
        return match ($stripeStatus) {
            StripeTransactionStatus::SUCCEEDED => TransactionStatus::SUCCESS,
            StripeTransactionStatus::FAILED => TransactionStatus::FAILED,
            default => TransactionStatus::PENDING,
        };
    }
}
