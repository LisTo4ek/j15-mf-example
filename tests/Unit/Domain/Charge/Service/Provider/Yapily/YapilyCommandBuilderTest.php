<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Provider\Yapily;

use App\Domain\Charge\Service\Provider\Yapily\YapilyCommandBuilder;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Currency;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

class YapilyCommandBuilderTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testPay(): void
    {
        $id = 123;
        $ref = 'ref';
        $amount = 100.02;
        $currency = Currency::GBP;

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getId')->willReturn($id);
        $charge->method('getOrderReference')->willReturn($ref);
        $charge->method('getAmount')->willReturn($amount);
        $charge->method('getCurrency')->willReturn($currency);

        $service = $this->createService();

        $command = $service->pay($charge);

        self::assertSame($ref, $command->paymentIdempotencyId);
        self::assertSame((string) $id, $command->paymentReference);
        self::assertSame($amount, $command->amount);
        self::assertSame($currency, $command->currency);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenNoTransactionsWillReturnNull(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);
        $charge
            ->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::CAPTURE)
            ->willReturn(null);

        $service = $this->createService();

        $command = $service->check($charge);

        self::assertNull($command);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenFoundTransactionWillReturnReference(): void
    {
        $ref = 'some-ref';

        $transaction = $this->createMock(Transaction::class);
        $transaction->method('getProviderRefId')->willReturn($ref);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge
            ->expects(self::once())
            ->method('findTransaction')
            ->with(TransactionType::CAPTURE)
            ->willReturn($transaction);

        $service = $this->createService();

        $command = $service->check($charge);

        self::assertSame($ref, $command->paymentRequestId);
    }

    private function createService(): YapilyCommandBuilder
    {
        return new YapilyCommandBuilder();
    }
}
