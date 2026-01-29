<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CardValidation;

use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutChargeStatus;

abstract class CardValidationStatusDeterminateService
{
    public static function matchStatus(CheckoutChargeStatus $status): CardValidationStatus
    {
        return match ($status) {
            CheckoutChargeStatus::OK,
            CheckoutChargeStatus::AUTO_CAPTURED,
            CheckoutChargeStatus::AUTHORIZED,
            CheckoutChargeStatus::VOIDED,
            CheckoutChargeStatus::PARTIALLY_REFUNDED,
            CheckoutChargeStatus::REFUNDED, => CardValidationStatus::SUCCESS,

            CheckoutChargeStatus::CREATED,
            CheckoutChargeStatus::PENDING, => CardValidationStatus::PENDING,

            default => CardValidationStatus::FAILED,
        };
    }
}
