<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Affirm;

use App\Entity\Enum\TransactionStatus;
use App\Provider\Affirm\Enum\AffirmStatus;

abstract class AffirmStatusMapper
{
    public static function authorizationStatus(AffirmStatus $affirmStatus): TransactionStatus
    {
        return match ($affirmStatus) {
            AffirmStatus::AUTHORIZED,
            AffirmStatus::CAPTURED,
            AffirmStatus::PARTIALLY_CAPTURED,
            AffirmStatus::PARTIALLY_REFUNDED,
            AffirmStatus::REFUNDED,
            AffirmStatus::VOIDED,
            AffirmStatus::PARTIALLY_VOIDED,
            => TransactionStatus::SUCCESS,

            AffirmStatus::CREATED,
            AffirmStatus::AUTH_EXPIRED,
            AffirmStatus::EXPIRED_AUTHORIZATION,
            AffirmStatus::CANCELED,
            AffirmStatus::DECLINED,
            AffirmStatus::FAILED,
            => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public static function captureStatus(AffirmStatus $affirmStatus): TransactionStatus
    {
        return match ($affirmStatus) {
            AffirmStatus::CAPTURED,
            AffirmStatus::PARTIALLY_CAPTURED,
            AffirmStatus::PARTIALLY_REFUNDED,
            AffirmStatus::REFUNDED,
            => TransactionStatus::SUCCESS,

            AffirmStatus::CREATED,
            AffirmStatus::AUTHORIZED,
            AffirmStatus::AUTH_EXPIRED,
            AffirmStatus::EXPIRED_AUTHORIZATION,
            AffirmStatus::CANCELED,
            AffirmStatus::DECLINED,
            AffirmStatus::FAILED,
            => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public static function voidStatus(AffirmStatus $affirmStatus): TransactionStatus
    {
        return match ($affirmStatus) {
            AffirmStatus::VOIDED,
            AffirmStatus::PARTIALLY_VOIDED,
            => TransactionStatus::SUCCESS,

            AffirmStatus::CREATED,
            AffirmStatus::AUTHORIZED,
            AffirmStatus::AUTH_EXPIRED,
            AffirmStatus::EXPIRED_AUTHORIZATION,
            AffirmStatus::CAPTURED,
            AffirmStatus::CANCELED,
            AffirmStatus::PARTIALLY_CAPTURED,
            AffirmStatus::PARTIALLY_REFUNDED,
            AffirmStatus::REFUNDED,
            AffirmStatus::DECLINED,
            AffirmStatus::FAILED,
            => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }

    public static function refundStatus(AffirmStatus $affirmStatus): TransactionStatus
    {
        return match ($affirmStatus) {
            AffirmStatus::PARTIALLY_REFUNDED,
            AffirmStatus::REFUNDED,
            => TransactionStatus::SUCCESS,

            AffirmStatus::CREATED,
            AffirmStatus::AUTH_EXPIRED,
            AffirmStatus::EXPIRED_AUTHORIZATION,
            AffirmStatus::AUTHORIZED,
            AffirmStatus::CAPTURED,
            AffirmStatus::PARTIALLY_CAPTURED,
            AffirmStatus::VOIDED,
            AffirmStatus::PARTIALLY_VOIDED,
            AffirmStatus::CANCELED,
            AffirmStatus::DECLINED,
            AffirmStatus::FAILED,
            => TransactionStatus::FAILED,

            default => TransactionStatus::PENDING,
        };
    }
}
