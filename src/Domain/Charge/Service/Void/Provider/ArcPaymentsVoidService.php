<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\ArcPayments\ArcPaymentsFlow;
use App\Entity\CheckoutCharge;

/**
 * @property ArcPaymentsFlow $flow
 */
class ArcPaymentsVoidService extends AmexVoidService
{
    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isArcPayments() ?? false;
    }
}
