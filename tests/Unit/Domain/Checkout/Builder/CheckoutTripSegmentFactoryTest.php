<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutTripSegmentFactory;
use App\Entity\CheckoutTrip;
use App\Entity\CheckoutTripSegment;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutTripSegmentFactoryTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewCheckoutTripSegment(): void
    {
        $checkoutTrip = self::createMock(CheckoutTrip::class);
        $checkoutTrip->expects(self::once())
            ->method('addSegment')
            ->with(self::isInstanceOf(CheckoutTripSegment::class));

        $departureAt = new \DateTimeImmutable();
        $origin = 'LIS';
        $destination = 'LON';

        $result = CheckoutTripSegmentFactory::create(
            $checkoutTrip,
            $departureAt,
            $origin,
            $destination
        );

        self::assertInstanceOf(CheckoutTripSegment::class, $result);
        self::assertEquals($checkoutTrip, $result->getTrip());
        self::assertEquals($departureAt, $result->getDepartureAt());
        self::assertEquals($origin, $result->getOrigin());
        self::assertEquals($destination, $result->getDestination());
    }
}
