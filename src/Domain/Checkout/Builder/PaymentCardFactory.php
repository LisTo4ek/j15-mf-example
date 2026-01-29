<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Entity\PaymentCard;

abstract class PaymentCardFactory
{
    public static function create(
        string $cardholderName,
        string $numberHash,
        string $expMonthHash,
        string $expYearHash,
        string $cvvHash,
        CardBrand $brand,
        string $last4Digits,
        CryptoProvider $cryptoProvider,
    ): PaymentCard {
        return new PaymentCard(
            $cardholderName,
            $numberHash,
            $expMonthHash,
            $expYearHash,
            $cvvHash,
            $brand,
            $last4Digits,
            $cryptoProvider,
        );
    }
}
