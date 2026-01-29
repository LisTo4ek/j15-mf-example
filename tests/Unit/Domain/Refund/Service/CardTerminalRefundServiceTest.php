<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Service;

use App\Domain\Refund\Service\CardTerminalRefund\CardTerminalRefundApplierInterface;
use App\Domain\Refund\Service\CardTerminalRefundService;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CardTerminalRefundServiceTest extends TestCase
{
    /** @var array<CardTerminalRefundApplierInterface>|null */
    private ?array $cardRefundAppliers = null;

    public function setUp(): void
    {
        parent::setUp();

        $this->cardRefundAppliers = [];
    }

    public function tearDown(): void
    {
        $this->cardRefundAppliers = null;

        parent::tearDown();
    }

    #[Test]
    #[DataProvider('hasSupportPaymentOptionDataProvider')]
    public function hasSupportWhenPaymentOptionMatchWillReturnTrue(
        PaymentOption $paymentOption
    ): void {
        $service = $this->createService();

        $result = $service->hasSupport($paymentOption);

        self::assertTrue($result);
    }

    #[Test]
    #[DataProvider('notHasSupportPaymentOptionDataProvider')]
    public function hasSupportWhenPaymentOptionNotMatchWillReturnFalse(
        PaymentOption $paymentOption
    ): void {
        $service = $this->createService();

        $result = $service->hasSupport($paymentOption);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function applyWhenNeitherProvidersHaveSupportWillReturnNull(): void
    {
        $provider = Provider::STRIPE;

        $refund = self::createMock(Refund::class);
        $refund->method('getProvider')
            ->willReturn($provider);

        $cardRefundApplier = self::createMock(CardTerminalRefundApplierInterface::class);

        $cardRefundApplier->expects(self::once())
            ->method('hasSupport')
            ->with($provider)
            ->willReturn(false);

        $cardRefundApplier->expects(self::never())
            ->method('apply');

        $this->cardRefundAppliers[] = $cardRefundApplier;

        $service = $this->createService();

        $result = $service->apply($refund);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function applyWhenProviderHasSupportWillReturnProviderRefundedDto(): void
    {
        $provider = Provider::STRIPE;

        $refund = self::createMock(Refund::class);
        $refund->method('getProvider')
            ->willReturn($provider);

        $cardRefundApplier = self::createMock(CardTerminalRefundApplierInterface::class);

        $cardRefundApplier->expects(self::once())
            ->method('hasSupport')
            ->with($provider)
            ->willReturn(true);

        $cardRefundApplier->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn(
                ProviderRefundedDto::create(
                    ProviderProcessingStatus::SUCCEEDED,
                    'some_ref_id',
                    'some_trans_id',
                )
            );

        $this->cardRefundAppliers[] = $cardRefundApplier;

        $service = $this->createService();

        $result = $service->apply($refund);

        self::assertInstanceOf(ProviderRefundedDto::class, $result);
    }

    /**
     * @return iterable<string, array<PaymentOption>>
     */
    public static function hasSupportPaymentOptionDataProvider(): iterable
    {
        yield 'With payment option CARD_TERMINALS' => [
            PaymentOption::CARD_TERMINAL,
        ];
    }

    /**
     * @return iterable<string, array<PaymentOption>>
     */
    public static function notHasSupportPaymentOptionDataProvider(): iterable
    {
        yield 'With payment option CARD' => [
            PaymentOption::CARD,
        ];

        yield 'With payment option POINTS' => [
            PaymentOption::POINTS,
        ];

        yield 'With payment option AFFIRM' => [
            PaymentOption::AFFIRM,
        ];
    }

    private function createService(): CardTerminalRefundService
    {
        return new CardTerminalRefundService(
            $this->cardRefundAppliers
        );
    }
}
