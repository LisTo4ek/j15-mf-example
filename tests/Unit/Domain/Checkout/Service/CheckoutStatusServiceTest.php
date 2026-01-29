<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Service\CheckoutStatusDeterminatorService;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutStatusServiceTest extends TestCase
{
    private MockObject|CheckoutStatusDeterminatorService|null $determinator;
    private ?CheckoutStatusService $service;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->determinator = self::createMock(CheckoutStatusDeterminatorService::class);
        $this->service = new CheckoutStatusService($this->determinator);
    }

    protected function tearDown(): void
    {
        $this->service = null;
        $this->determinator = null;

        parent::tearDown();
    }

    #[Test]
    public function testCancel(): void
    {
        $checkout = new Checkout(null, '', '', '', 0.0, Currency::USD);
        $payment = new CheckoutPayment($checkout, PaymentOption::CARD, 0.0);
        $charge = new CheckoutCharge($payment, 0.0, Provider::MANUAL);

        $this->service->cancel($checkout);

        self::assertEquals(CheckoutStatus::CANCELED, $checkout->getStatus());
        self::assertEquals(CheckoutStatus::CANCELED, $payment->getStatus());
        self::assertEquals(CheckoutChargeStatus::CANCELED, $charge->getStatus());
    }

    #[Test]
    #[DataProvider('dataRefresh')]
    public function testRefresh(
        CheckoutStatus $status
    ): void {
        $checkout = new Checkout(null, '', '', '', 0.0, Currency::USD);
        $payment1 = new CheckoutPayment($checkout, PaymentOption::CARD, 0.0);
        $payment2 = new CheckoutPayment($checkout, PaymentOption::POINTS, 0.0);

        $this->determinator->expects(self::exactly(3))
            ->method('determine')
            ->willReturn($status);

        $this->service->refresh($checkout);

        self::assertEquals($status, $checkout->getStatus());
        self::assertEquals($status, $payment1->getStatus());
        self::assertEquals($status, $payment2->getStatus());
    }

    /**
     * @return array<array<int, CheckoutStatus>>
     */
    public static function dataRefresh(): array
    {
        return \array_map(fn (CheckoutStatus $status) => [$status], CheckoutStatus::cases());
    }
}
