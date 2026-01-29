<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Capture\Provider;

use App\Entity\CheckoutCharge;

class ArcPaymentsCaptureService extends AmexCaptureService
{
    protected const bool WITH_AIRLINE_DATA = true;

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isArcPayments() ?? false;
    }
}
