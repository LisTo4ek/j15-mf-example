<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutItemFactory;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\Enum\CheckoutItemType;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutItemFactoryTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewCheckoutItem(): void
    {
        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('addItem')
            ->with(self::isInstanceOf(CheckoutItem::class));

        $type = CheckoutItemType::FLIGHT;
        $amount = 12000.0;
        $description = 'some_description';

        $result = CheckoutItemFactory::create(
            $checkout,
            $type,
            $amount,
            $description,
            false
        );

        self::assertInstanceOf(CheckoutItem::class, $result);
        self::assertEquals($checkout, $result->getCheckout());
        self::assertEquals($type, $result->getType());
        self::assertEquals($amount, $result->getAmount());
        self::assertEquals($description, $result->getDescription());
    }
}
