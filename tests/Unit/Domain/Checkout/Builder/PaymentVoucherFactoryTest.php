<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\PaymentVoucherFactory;
use App\Entity\PaymentVoucher;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentVoucherFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentDetails(): void
    {
        $code = 'test_code';

        $result = PaymentVoucherFactory::create(
            $code,
        );

        self::assertInstanceOf(PaymentVoucher::class, $result);
        self::assertEquals($code, $result->getCode());
    }
}
