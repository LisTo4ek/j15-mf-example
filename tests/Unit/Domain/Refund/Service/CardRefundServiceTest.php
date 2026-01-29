<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Service;

use App\Domain\Refund\Service\CardRefund\CardRefundApplierInterface;
use App\Domain\Refund\Service\CardRefundService;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CardRefundServiceTest extends TestCase
{
    /** @var array<CardRefundApplierInterface>|null */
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
        PaymentOption $paymentOption,
    ): void {
        $service = $this->createService();

        $result = $service->hasSupport($paymentOption);

        self::assertTrue($result);
    }

    #[Test]
    #[DataProvider('notHasSupportPaymentOptionDataProvider')]
    public function hasSupportWhenPaymentOptionNotMatchWillReturnFalse(
        PaymentOption $paymentOption,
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

        $cardRefundApplier = self::createMock(CardRefundApplierInterface::class);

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

        $cardRefundApplier = $this->createMock(CardRefundApplierInterface::class);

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
     * @return iterable<string, array{PaymentOption}>
     */
    public static function hasSupportPaymentOptionDataProvider(): iterable
    {
        yield 'With payment option CARD' => [
            PaymentOption::CARD,
        ];

        yield 'With payment option CARD_TOKEN' => [
            PaymentOption::CARD_TOKEN,
        ];

        yield 'With payment option CARD_TOKEN_TERMINAL' => [
            PaymentOption::CARD_TOKEN_TERMINAL,
        ];

        yield 'With payment option CARD_TERMINAL' => [
            PaymentOption::CARD_TERMINAL,
        ];

        yield 'With payment option AFFIRM' => [
            PaymentOption::AFFIRM,
        ];
    }

    /**
     * @return iterable<string, array{PaymentOption}>
     */
    public static function notHasSupportPaymentOptionDataProvider(): iterable
    {
        yield 'With payment option POINTS' => [
            PaymentOption::POINTS,
        ];
    }

    private function createService(): CardRefundService
    {
        return new CardRefundService(
            $this->cardRefundAppliers
        );
    }
}
