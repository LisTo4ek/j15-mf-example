<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Handler;

use App\Domain\Charge\Handler\CaptureHandler;
use App\Domain\Charge\Message\AsyncAutoCaptureMessage;
use App\Domain\Charge\Message\CaptureMessage;
use App\Domain\Charge\Service\Capture\CaptureService;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Dto\CaptureResultDto;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\ExceptionLogger;
use App\Service\Settings\SettingsService;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CaptureHandlerTest extends TestCase
{
    private CheckoutChargeRepository|MockObject|null $repository = null;
    private CheckStatusService|MockObject|null $checkStatusService = null;
    private CaptureService|MockObject|null $captureService = null;
    private SettingsService|MockObject|null $settingsService = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(CheckoutChargeRepository::class);
        $this->checkStatusService = self::createMock(CheckStatusService::class);
        $this->captureService = self::createMock(CaptureService::class);
        $this->settingsService = self::createMock(SettingsService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->repository = null;
        $this->checkStatusService = null;
        $this->captureService = null;
        $this->settingsService = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidChargeStatusDataProvider')]
    public function testHandleAsyncWhenCheckoutStatusNotValidForAutoCaptureWillNotProcess(
        CheckoutChargeStatus $status,
    ): void {
        $charge = $this->createCharge();
        $charge->setStatus($status);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($charge->getId())
            ->willReturn($charge);

        $this->checkStatusService->expects(self::never())
            ->method('checkStatus');

        $this->captureService->expects(self::never())
            ->method('capture');

        $message = $this->createAsyncMessage($charge);

        $handler = $this->createHandler();

        $handler->handleAsync($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidChargeStatusDataProvider')]
    public function testHandleAsyncWhenCheckoutStatusAfterAdditionalCheckNotValidForAutoCaptureWillNotProcess(
        CheckoutChargeStatus $status,
    ): void {
        $charge = $this->createCharge();
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($charge->getId())
            ->willReturn($charge);

        $this->checkStatusService->expects(self::once())
            ->method('checkStatus')
            ->with($charge, true)
            ->willReturnCallback(
                static function (CheckoutCharge $charge) use ($status): bool {
                    $charge->setStatus($status);

                    return true;
                }
            );

        $this->captureService->expects(self::never())
            ->method('capture');

        $message = $this->createAsyncMessage($charge);

        $handler = $this->createHandler();

        $handler->handleAsync($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notSuccessfulAutoCaptureChargeStatusDataProvider')]
    public function testHandleAsyncWhenCheckoutStatusAfterCaptureIsNotAutoCapturedWillCheckStatus(
        CheckoutChargeStatus $status,
    ): void {
        $charge = $this->createCharge();
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($charge->getId())
            ->willReturn($charge);

        $this->checkStatusService->expects(self::exactly(2))
            ->method('checkStatus')
            ->with($charge, true)
            ->willReturn(true);

        $this->captureService->expects(self::once())
            ->method('capture')
            ->willReturnCallback(
                static function (CheckoutCharge $charge) use ($status): ?CaptureResultDto {
                    $charge->setStatus($status);

                    return null;
                }
            );

        $message = $this->createAsyncMessage($charge);

        $handler = $this->createHandler();

        $handler->handleAsync($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHandleAsyncWhenCheckoutStatusAfterCaptureIsAutoCapturedWillCheckStatus(): void
    {
        $charge = $this->createCharge();
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($charge->getId())
            ->willReturn($charge);

        $this->checkStatusService->expects(self::once())
            ->method('checkStatus')
            ->with($charge, true)
            ->willReturn(true);

        $this->captureService->expects(self::once())
            ->method('capture')
            ->willReturnCallback(
                static function (CheckoutCharge $charge): CaptureResultDto {
                    $charge->setStatus(CheckoutChargeStatus::AUTO_CAPTURED);

                    return CaptureResultDto::create();
                }
            );

        $message = $this->createAsyncMessage($charge);

        $handler = $this->createHandler();

        $handler->handleAsync($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHandleSyncWhenProviderChargeCapturingServiceReturnNullWillReturnSystemErrorResultStatus(): void
    {
        $charge = $this->createCharge();
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        $this->captureService->expects(self::once())
            ->method('capture')
            ->with($charge, null)
            ->willReturn(null);

        $message = $this->createMessage($charge);

        $handler = $this->createHandler();

        $result = $handler->handleSync($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals($charge, $result->getObject());
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
        self::assertEquals(CheckoutChargeStatus::AUTHORIZED, $charge->getStatus());
    }

    /**
     * @return iterable<string, array{status: CheckoutChargeStatus}>
     */
    public static function notValidChargeStatusDataProvider(): iterable
    {
        foreach (CheckoutChargeStatus::cases() as $status) {
            if ($status === CheckoutChargeStatus::AUTHORIZED) {
                continue;
            }

            yield "with status {$status->value}" => ['status' => $status];
        }
    }

    /**
     * @return iterable<string, array{status: CheckoutChargeStatus}>
     */
    public static function notSuccessfulAutoCaptureChargeStatusDataProvider(): iterable
    {
        foreach (CheckoutChargeStatus::cases() as $status) {
            if ($status === CheckoutChargeStatus::AUTO_CAPTURED) {
                continue;
            }

            yield "with status {$status->value}" => ['status' => $status];
        }
    }

    private function createHandler(): CaptureHandler
    {
        return new CaptureHandler(
            $this->repository,
            $this->checkStatusService,
            $this->captureService,
            $this->settingsService,
            $this->logger
        );
    }

    private function createMessage(CheckoutCharge $charge): CaptureMessage
    {
        return CaptureMessage::create($charge);
    }

    private function createAsyncMessage(CheckoutCharge $charge): AsyncAutoCaptureMessage
    {
        return new AsyncAutoCaptureMessage($charge->getId());
    }

    /**
     * @throws Exception
     */
    private function createCharge(): CheckoutCharge
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->method('getCheckout')
            ->willReturn(self::createMock(Checkout::class));

        $charge = new CheckoutCharge(
            $checkoutPayment,
            1000,
            Provider::STRIPE
        );

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', 1);

        return $charge;
    }
}
