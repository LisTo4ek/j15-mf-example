<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\PaymentAffirmFactory;
use App\Entity\PaymentAffirm;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentAffirmFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentPoints(): void
    {
        $orderId = 'test_order_id';
        $affirmCheckoutId = 'test_affirm_checkout_id';

        $result = PaymentAffirmFactory::create(
            $orderId,
            $affirmCheckoutId
        );

        self::assertInstanceOf(PaymentAffirm::class, $result);
        self::assertEquals($orderId, $result->getOrderId());
        self::assertEquals($affirmCheckoutId, $result->getAffirmCheckoutId());
    }
}
