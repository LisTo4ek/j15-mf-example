<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Entity\Enum\TransactionStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;

class AmexTransactionStatusMatcher
{
    public function authenticationStatus(AmexOrderStatus $orderStatus): TransactionStatus
    {
        return match ($orderStatus) {
            AmexOrderStatus::FAILED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL, => TransactionStatus::FAILED,

            AmexOrderStatus::AUTHENTICATION_INITIATED, => TransactionStatus::INCOMPLETE,

            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED, => TransactionStatus::SUCCESS,

            default => TransactionStatus::PENDING
        };
    }

    public function authorizationStatus(AmexOrderStatus $orderStatus): TransactionStatus
    {
        return match ($orderStatus) {
            AmexOrderStatus::FAILED,
            AmexOrderStatus::AUTHENTICATION_INITIATED,
            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL, => TransactionStatus::FAILED,

            AmexOrderStatus::AUTHORIZED,
            AmexOrderStatus::CAPTURED,
            AmexOrderStatus::PARTIALLY_CAPTURED, => TransactionStatus::SUCCESS,

            default => TransactionStatus::PENDING
        };
    }

    public function captureStatus(AmexOrderStatus $orderStatus): ?TransactionStatus
    {
        return match ($orderStatus) {
            AmexOrderStatus::FAILED,
            AmexOrderStatus::AUTHENTICATION_INITIATED,
            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL,
            AmexOrderStatus::AUTHORIZED, => TransactionStatus::FAILED,

            AmexOrderStatus::CAPTURED,
            AmexOrderStatus::PARTIALLY_CAPTURED, => TransactionStatus::SUCCESS,

            default => TransactionStatus::PENDING
        };
    }

    public function voidStatus(AmexOrderStatus $orderStatus): ?TransactionStatus
    {
        return match ($orderStatus) {
            AmexOrderStatus::FAILED,
            AmexOrderStatus::AUTHENTICATION_INITIATED,
            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL,
            AmexOrderStatus::AUTHORIZED,
            AmexOrderStatus::CAPTURED,
            AmexOrderStatus::PARTIALLY_CAPTURED, => TransactionStatus::FAILED,

            AmexOrderStatus::CANCELLED, => TransactionStatus::SUCCESS,

            default => TransactionStatus::PENDING
        };
    }

    public function refundStatus(AmexOrderStatus $orderStatus): ?TransactionStatus
    {
        return match ($orderStatus) {
            AmexOrderStatus::FAILED,
            AmexOrderStatus::AUTHENTICATION_INITIATED,
            AmexOrderStatus::AUTHENTICATED,
            AmexOrderStatus::AUTHENTICATION_NOT_NEEDED,
            AmexOrderStatus::AUTHENTICATION_UNSUCCESSFUL,
            AmexOrderStatus::AUTHORIZED,
            AmexOrderStatus::CAPTURED,
            AmexOrderStatus::PARTIALLY_CAPTURED,
            AmexOrderStatus::CANCELLED, => TransactionStatus::FAILED,

            AmexOrderStatus::REFUND_REQUESTED, => TransactionStatus::INCOMPLETE,

            AmexOrderStatus::REFUNDED,
            AmexOrderStatus::PARTIALLY_REFUNDED, => TransactionStatus::SUCCESS,

            default => TransactionStatus::PENDING
        };
    }
}
