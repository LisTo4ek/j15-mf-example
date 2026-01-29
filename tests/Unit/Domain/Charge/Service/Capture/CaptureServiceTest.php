<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Capture;

use App\Domain\Charge\Service\Capture\CaptureService;
use App\Domain\Charge\Service\Capture\CaptureServiceInterface;
use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Dto\CaptureResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CaptureServiceTest extends TestCase
{
    /** @var array<CaptureServiceInterface>|null */
    private ?array $services = null;
    private ChargeUpdateService|MockObject|null $chargeUpdateService = null;
    private ChargeProcessService|MockObject|null $chargeProcessService = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->services = [];
        $this->chargeUpdateService = self::createMock(ChargeUpdateService::class);
        $this->chargeProcessService = self::createMock(ChargeProcessService::class);
    }

    public function tearDown(): void
    {
        $this->services = null;
        $this->chargeUpdateService = null;
        $this->chargeProcessService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWhenPassedChargeNotContainProviderWillReturnNull(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getProvider')
            ->willReturn(null);

        $result = $this->createService()->capture($charge, 1.0, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWhenPassedChargeNotContainProviderTransactionIdWillReturnNull(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $charge->method('getProvider')
            ->willReturn(Provider::PAYNT);

        $charge->expects(self::once())
            ->method('getOrderReference')
            ->willReturn(null);

        $result = $this->createService()->capture($charge, 1.0, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWhenProviderServiceNotFoundWillReturnNull(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $charge->method('getProvider')
            ->willReturn(Provider::PAYNT);

        $charge->expects(self::once())
            ->method('getOrderReference')
            ->willReturn('some_transaction_id');

        $result = $this->createService()->capture($charge, 1.0, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWillProcessChargeAndReturnChargeResultDto(): void
    {
        $amount = 1.0;
        $provider = Provider::PAYNT;
        $charge = $this->createMock(CheckoutCharge::class);

        $charge->method('getProvider')
            ->willReturn($provider);

        $charge->method('getOrderReference')
            ->willReturn('some_transaction_id');

        $service = self::createMock(CaptureServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->with($charge)
            ->willReturn(true);

        $captureResultDto = CaptureResultDto::create(
            [
                new TransactionDto(TransactionType::AUTHORIZATION, TransactionStatus::PENDING, $amount),
            ]
        );

        $service->expects(self::once())
            ->method('capture')
            ->with($charge, $amount)
            ->willReturn($captureResultDto);

        $this->services = [$service];

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with(
                $charge,
                null,
            );

        $result = $this->createService()->capture($charge, $amount, true);

        self::assertSame($captureResultDto, $result);
    }

    private function createService(): CaptureService
    {
        return new CaptureService(
            $this->services,
            $this->chargeUpdateService,
            $this->chargeProcessService,
        );
    }
}
