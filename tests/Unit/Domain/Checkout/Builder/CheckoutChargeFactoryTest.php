<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutChargeFactory;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutChargeFactoryTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewCheckoutCharge(): void
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->expects(self::once())
            ->method('addCharge')
            ->with(self::isInstanceOf(CheckoutCharge::class));

        $amount = 9999.9;
        $provider = Provider::MANUAL;

        $result = CheckoutChargeFactory::create(
            $checkoutPayment,
            $amount,
            $provider
        );

        self::assertInstanceOf(CheckoutCharge::class, $result);
        self::assertEquals($checkoutPayment, $result->getCheckoutPayment());
        self::assertEquals($amount, $result->getAmount());
        self::assertEquals($provider, $result->getProvider());
        self::assertEquals(CheckoutChargeStatus::CREATED, $result->getStatus());
    }
}
