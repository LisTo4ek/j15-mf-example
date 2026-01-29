<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\PaymentPromoCodeFactory;
use App\Entity\PaymentPromoCode;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentPromoCodeFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentPromoCodeDetails(): void
    {
        $code = 'test_code';

        $result = PaymentPromoCodeFactory::create(
            $code,
        );

        self::assertInstanceOf(PaymentPromoCode::class, $result);
        self::assertEquals($code, $result->getCode());
    }
}
