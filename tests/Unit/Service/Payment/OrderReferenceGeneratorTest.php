<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Payment;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\PaymentOption;
use App\Service\Payment\OrderReferenceGenerator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

class OrderReferenceGeneratorTest extends TestCase
{
    #[Test]
    #[DataProvider('provideGenerateTransactionId')]
    public function testGenerate(
        Uuid $checkoutId,
        int $chargeId,
        PaymentOption $po,
        string $expected,
    ): void {
        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getId')->willReturn($checkoutId);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getCheckout')->willReturn($checkout);
        $charge->method('getId')->willReturn($chargeId);
        $charge->method('getPaymentOption')->willReturn($po);

        $transactionId = OrderReferenceGenerator::generate($charge);

        self::assertEquals($expected, $transactionId);
    }

    /**
     * @return iterable<array{Uuid, int, PaymentOption, string}>
     */
    public static function provideGenerateTransactionId(): iterable
    {
        yield 'short checkout id' => [
            Uuid::fromString('12345678-1234-1234-1234-123456789012'),
            1,
            PaymentOption::CARD,
            '12345678-1234-1234-1234-1234567890-1',
        ];

        yield 'long checkout id' => [
            Uuid::fromString('12345678-1234-1234-1234-123456789012'),
            123456789,
            PaymentOption::CARD,
            '12345678-1234-1234-1234-12-123456789',
        ];

        yield 'long checkout id for pay_by_bank' => [
            Uuid::fromString('12345678-1234-1234-1234-123456789012'),
            123456789,
            PaymentOption::PAY_BY_BANK,
            '12345678-1234-1234-1234-1-123456789',
        ];
    }
}
