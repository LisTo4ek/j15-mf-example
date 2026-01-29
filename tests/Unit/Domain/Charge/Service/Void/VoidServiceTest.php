<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Void;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Charge\Service\Void\VoidService;
use App\Domain\Charge\Service\Void\VoidServiceInterface;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class VoidServiceTest extends TestCase
{
    /** @var array<VoidServiceInterface>|null */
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
    public function testVoidWhenNoProviderWillReturnNull(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getProvider')
            ->willReturn(null);

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $this->chargeProcessService->expects(self::never())
            ->method('process');

        $result = $this->createService()->void($charge);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testVoidWhenNoProviderTransactionWillReturnNull(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getProvider')
            ->willReturn(Provider::AMEX);
        $charge->method('getOrderReference')
            ->willReturn(null);

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $this->chargeProcessService->expects(self::never())
            ->method('process');

        $result = $this->createService()->void($charge);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testVoidWhenNoSupportedServicesWillReturnNull(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getProvider')
            ->willReturn(Provider::AMEX);
        $charge->method('getOrderReference')
            ->willReturn('some_ref_id');

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $this->chargeProcessService->expects(self::never())
            ->method('process');

        $voidService = self::createMock(VoidServiceInterface::class);
        $voidService->expects(self::once())
            ->method('hasSupport')
            ->with($charge)
            ->willReturn(false);

        $this->services[] = $voidService;

        $result = $this->createService()->void($charge);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testVoidWhenSupportedWillReturnVoidResult(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getProvider')
            ->willReturn(Provider::AMEX);
        $charge->method('getOrderReference')
            ->willReturn('some_ref_id');
        $charge->method('getStatus')
            ->willReturn(CheckoutChargeStatus::VOIDED);

        $resultDto = VoidResultDto::create();

        $voidService = self::createMock(VoidServiceInterface::class);
        $voidService->expects(self::once())
            ->method('hasSupport')
            ->with($charge)
            ->willReturn(true);

        $voidService->expects(self::once())
            ->method('void')
            ->with($charge)
            ->willReturn($resultDto);

        $this->services[] = $voidService;

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge);

        $this->chargeProcessService->expects(self::once())
            ->method('process')
            ->with($charge, $resultDto, false);

        $result = $this->createService()->void($charge);

        self::assertEquals($resultDto, $result);
    }

    private function createService(): VoidService
    {
        return new VoidService(
            $this->services,
            $this->chargeUpdateService,
            $this->chargeProcessService,
        );
    }
}
