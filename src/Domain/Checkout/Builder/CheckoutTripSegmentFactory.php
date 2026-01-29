<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\CheckoutTrip;
use App\Entity\CheckoutTripSegment;

abstract class CheckoutTripSegmentFactory
{
    public static function create(
        CheckoutTrip $checkoutTrip,
        \DateTimeImmutable $departureAt,
        string $origin,
        string $destination
    ): CheckoutTripSegment {
        return new CheckoutTripSegment(
            $checkoutTrip,
            $departureAt,
            $origin,
            $destination
        );
    }
}
