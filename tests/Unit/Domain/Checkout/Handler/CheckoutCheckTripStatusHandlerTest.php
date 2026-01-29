<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Handler;

use App\Domain\Charge\Message\AsyncCheckTripStatusMessage;
use App\Domain\Checkout\Dto\CheckTripStatusDto;
use App\Domain\Checkout\Handler\CheckoutCheckTripStatusHandler;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\TripStatus\CheckTripStatusService;
use App\Entity\Checkout;
use App\Entity\Enum\TripStatus;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutCheckTripStatusHandlerTest extends TestCase
{
    private CheckoutRepository|MockObject|null $checkoutRepository = null;
    private CheckTripStatusService|MockObject|null $checkTripStatusService = null;
    private CheckoutProcessor|MockObject|null $checkoutProcessor = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->checkoutRepository = self::createMock(CheckoutRepository::class);
        $this->checkTripStatusService = self::createMock(CheckTripStatusService::class);
        $this->checkoutProcessor = self::createMock(CheckoutProcessor::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->checkoutRepository = null;
        $this->checkTripStatusService = null;
        $this->checkoutProcessor = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWhenCheckoutIsFoundAndTripStatusIsUpdated(): void
    {
        $message = new AsyncCheckTripStatusMessage('checkout-id');
        $tripId = 'trip-id';
        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getRefId')->willReturn($tripId);
        $tripStatus = TripStatus::FINISHED;
        $resultDto = CheckTripStatusDto::create($tripId, $tripStatus);

        $this->checkoutRepository
            ->expects(self::once())
            ->method('find')
            ->with('checkout-id')
            ->willReturn($checkout);

        $this->checkTripStatusService
            ->expects(self::once())
            ->method('checkTripStatus')
            ->with($checkout->getRefId())
            ->willReturn($resultDto);

        $this->checkoutProcessor
            ->expects(self::once())
            ->method('updateTripStatus')
            ->with($checkout, $tripStatus);

        $this->logger
            ->expects(self::never())
            ->method('error');

        $handler = $this->createHandler();

        $handler($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWhenCheckoutIsNotFound(): void
    {
        $message = new AsyncCheckTripStatusMessage('checkout-id');

        $this->checkoutRepository
            ->expects(self::once())
            ->method('find')
            ->with('checkout-id')
            ->willReturn(null);

        $this->checkTripStatusService
            ->expects(self::never())
            ->method('checkTripStatus');

        $this->checkoutProcessor
            ->expects(self::never())
            ->method('updateTripStatus');

        $this->logger
            ->expects(self::never())
            ->method('error');

        $handler = $this->createHandler();

        $handler($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWhenExceptionIsLoggedWhenThrown(): void
    {
        $message = new AsyncCheckTripStatusMessage('checkout-id');
        $tripId = 'trip-id';
        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getRefId')->willReturn($tripId);

        $this->checkoutRepository
            ->expects(self::once())
            ->method('find')
            ->with('checkout-id')
            ->willReturn($checkout);

        $this->checkTripStatusService
            ->expects(self::once())
            ->method('checkTripStatus')
            ->with($checkout->getRefId())
            ->willThrowException(new \Exception('error'));

        $this->checkoutProcessor
            ->expects(self::never())
            ->method('updateTripStatus');

        $this->logger
            ->expects(self::once())
            ->method('error')
            ->with(self::isInstanceOf(\Exception::class));

        $handler = $this->createHandler();

        $handler($message);
    }

    private function createHandler(): CheckoutCheckTripStatusHandler
    {
        return new CheckoutCheckTripStatusHandler(
            $this->checkoutRepository,
            $this->checkTripStatusService,
            $this->checkoutProcessor,
            $this->logger,
        );
    }
}
