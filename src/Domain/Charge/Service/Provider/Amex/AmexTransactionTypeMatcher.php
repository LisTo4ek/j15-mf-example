<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Entity\Enum\TransactionType;
use App\Provider\Amex\Enum\AmexTransactionType;

class AmexTransactionTypeMatcher
{
    public function matchType(AmexTransactionType $amexType): TransactionType
    {
        return match ($amexType) {
            AmexTransactionType::AUTHENTICATION
            => TransactionType::AUTHENTICATION,
            AmexTransactionType::AUTHORIZATION, AmexTransactionType::AUTHORIZATION_UPDATE
            => TransactionType::AUTHORIZATION,
            AmexTransactionType::CAPTURE, AmexTransactionType::PAYMENT
            => TransactionType::CAPTURE,
            AmexTransactionType::VOID_AUTHORIZATION
            => TransactionType::VOID,
            AmexTransactionType::VOID_CAPTURE, AmexTransactionType::VOID_PAYMENT
            => TransactionType::VOID_CAPTURE,
            AmexTransactionType::REFUND, AmexTransactionType::REFUND_REQUEST, AmexTransactionType::VOID_REFUND
            => TransactionType::REFUND,
            default => throw new \UnexpectedValueException("Unknown Amex transaction type: {$amexType->value}"),
        };
    }
}
