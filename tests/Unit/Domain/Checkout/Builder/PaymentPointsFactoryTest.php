<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\PaymentPointsFactory;
use App\Entity\PaymentPoints;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentPointsFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentPoints(): void
    {
        $type = 'test_point';
        $quantity = 10;

        $result = PaymentPointsFactory::create(
            $type,
            $quantity
        );

        self::assertInstanceOf(PaymentPoints::class, $result);
        self::assertEquals($type, $result->getType());
        self::assertEquals($quantity, $result->getQuantity());
    }
}
