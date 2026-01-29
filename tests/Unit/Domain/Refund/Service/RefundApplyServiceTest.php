<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Service;

use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\RefundApplierInterface;
use App\Domain\Refund\Service\RefundApplyService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\PaymentOption;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class RefundApplyServiceTest extends TestCase
{
    /** @var array<RefundApplierInterface>|null */
    private ?array $refundAppliers = null;

    public function setUp(): void
    {
        parent::setUp();

        $this->refundAppliers = [];
    }

    public function tearDown(): void
    {
        $this->refundAppliers = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function applyWhenNeitherPaymentOptionsHaveSupportWillReturnNull(): void
    {
        $paymentOption = PaymentOption::POINTS;

        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')
            ->willReturn($paymentOption);

        $refund = self::createMock(Refund::class);
        $refund->method('getCheckoutCharge')
            ->willReturn($charge);

        $refundApplier = self::createMock(RefundApplierInterface::class);

        $refundApplier->expects(self::once())
            ->method('hasSupport')
            ->with($paymentOption)
            ->willReturn(false);

        $refundApplier->expects(self::never())
            ->method('apply');

        $this->refundAppliers[] = $refundApplier;

        $service = $this->createService();

        $result = $service->apply($refund);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function applyWhenPaymentOptionHasSupportWillReturnProviderRefundedDto(): void
    {
        $paymentOption = PaymentOption::POINTS;

        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')
            ->willReturn($paymentOption);

        $refund = self::createMock(Refund::class);
        $refund->method('getCheckoutCharge')
            ->willReturn($charge);

        $refundApplier = self::createMock(RefundApplierInterface::class);

        $refundApplier->expects(self::once())
            ->method('hasSupport')
            ->with($paymentOption)
            ->willReturn(true);

        $refundApplier->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn(
                ProviderRefundedDto::create(
                    ProviderProcessingStatus::SUCCEEDED,
                    'some_ref_id',
                    'some_trans_id',
                )
            );

        $this->refundAppliers[] = $refundApplier;

        $service = $this->createService();

        $result = $service->apply($refund);

        self::assertInstanceOf(ProviderRefundedDto::class, $result);
    }

    private function createService(): RefundApplyService
    {
        return new RefundApplyService(
            $this->refundAppliers
        );
    }
}
