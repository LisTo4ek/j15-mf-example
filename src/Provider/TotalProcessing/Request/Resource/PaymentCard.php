<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Request\Resource;

use App\Provider\Common\Request\Resource\PaymentCard as ProviderPaymentCard;

final class PaymentCard extends ProviderPaymentCard
{
    public static function create(
        string $firstName,
        string $lastName,
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv
    ): self {
        return new self($firstName, $lastName, $number, $expMonth, $expYear, $cvv);
    }
}
