<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Handler;

use App\Domain\Charge\Service\FraudService;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\ProviderWebhook\Dto\ProviderNotificationResultDto;
use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Handler\ProviderNotificationHandler;
use App\Domain\ProviderWebhook\Message\ProviderNotificationMessage;
use App\Domain\ProviderWebhook\Service\NotificationProcessor;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Service\Link\NextStepLinkGeneratorService;
use App\Service\Log\ExceptionLogger;
use App\Service\NextStep\NextStepChargeService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ProviderNotificationHandlerTest extends TestCase
{
    /** @var array<ProviderNotificationServiceInterface>|null */
    private ?array $services = null;
    private NotificationProcessor|MockObject|null $notificationProcessor = null;
    private NextStepChargeService|MockObject|null $nextStepChargeService = null;
    private NextStepLinkGeneratorService|MockObject|null $nextStepLinkGenerator = null;
    private FraudService|MockObject|null $fraudService = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->services = [];
        $this->notificationProcessor = self::createMock(NotificationProcessor::class);
        $this->nextStepChargeService = self::createMock(NextStepChargeService::class);
        $this->nextStepLinkGenerator = self::createMock(NextStepLinkGeneratorService::class);
        $this->fraudService = self::createMock(FraudService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->services = null;
        $this->notificationProcessor = null;
        $this->nextStepChargeService = null;
        $this->nextStepLinkGenerator = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function testInvokeWhenNothingHandlersHasSupportWillReturnResultDtoWithSystemErrorStatus(
        Provider $provider,
    ): void {
        $this->notificationProcessor->expects(self::never())
            ->method('process');

        $handler = $this->createHandler();

        $message = $this->createMessage($provider, self::createMock(RequestInterface::class));

        $result = $handler($message);

        self::assertInstanceOf(ProviderNotificationResultDto::class, $result);
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->status);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function testInvokeWhenHandlersReturnNullWillReturnResultDtoWithValidationErrorStatus(
        Provider $provider,
    ): void {
        $request = self::createMock(RequestInterface::class);
        $message = $this->createMessage($provider, $request);

        $service = self::createMock(ProviderNotificationServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->willReturn(true);

        $service->expects(self::once())
            ->method('process')
            ->with($request)
            ->willReturn(null);

        $this->notificationProcessor->expects(self::never())
            ->method('process');

        $this->services[] = $service;

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(ProviderNotificationResultDto::class, $result);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->status);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function testInvokeWhenChargeNotFoundWillReturnResultDtoWithValidationErrorStatus(
        Provider $provider,
    ): void {
        $request = self::createMock(RequestInterface::class);
        $message = $this->createMessage($provider, $request);

        $externalId = 'test_external_id';

        $dto = ProviderWebhookDto::create($externalId);

        $service = self::createMock(ProviderNotificationServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->willReturn(true);

        $service->expects(self::once())
            ->method('process')
            ->with($request)
            ->willReturn($dto);

        $this->services[] = $service;

        $this->notificationProcessor->expects(self::once())
            ->method('process')
            ->with($provider, $dto, false)
            ->willReturn(null);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(ProviderNotificationResultDto::class, $result);
        self::assertEquals(ResultStatus::NOT_FOUND, $result->status);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenChargeHasStatusOkWillReturnChargeStatus(): void
    {
        $request = self::createMock(RequestInterface::class);
        $provider = Provider::STRIPE;

        $message = $this->createMessage($provider, $request);

        $externalId = 'test_external_id';

        $dto = ProviderWebhookDto::create($externalId);
        $charge = $this->createCharge(CheckoutChargeStatus::OK);

        $service = self::createMock(ProviderNotificationServiceInterface::class);
        $service->expects(self::once())
            ->method('hasSupport')
            ->willReturn(true);

        $service->expects(self::once())
            ->method('process')
            ->with($request)
            ->willReturn($dto);

        $this->services[] = $service;

        $this->notificationProcessor->expects(self::once())
            ->method('process')
            ->with($provider, $dto, false)
            ->willReturn($charge);

        $contentId = 'test_next_step';
        $nextStepLink = 'test_next_step_link';

        $this->nextStepChargeService->expects(self::once())
            ->method('find')
            ->with($charge)
            ->willReturn($contentId);

        $this->nextStepLinkGenerator->expects(self::once())
            ->method('generate')
            ->with($contentId)
            ->willReturn($nextStepLink);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(ProviderNotificationResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->status);
        self::assertEquals($nextStepLink, $result->redirectUrl);
    }

    /**
     * @return iterable<string, array<int, Provider>>
     */
    public static function providerDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    /**
     * @return iterable<string, array<int, CheckoutChargeStatus>>
     */
    public static function checkoutStatusNotOkDataProvider(): iterable
    {
        foreach (CheckoutChargeStatus::cases() as $status) {
            if (CheckoutChargeStatus::OK === $status) {
                continue;
            }

            yield "with checkout status $status->value" => [
                $status,
            ];
        }
    }

    private function createHandler(): ProviderNotificationHandler
    {
        return new ProviderNotificationHandler(
            $this->services,
            $this->nextStepChargeService,
            $this->nextStepLinkGenerator,
            $this->notificationProcessor,
            $this->fraudService,
            $this->logger,
        );
    }

    private function createMessage(Provider $provider, RequestInterface $request): ProviderNotificationMessage
    {
        return ProviderNotificationMessage::create(
            $provider,
            $request
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(CheckoutChargeStatus $status): CheckoutCharge
    {
        $charge = new CheckoutCharge(
            $this->createMock(CheckoutPayment::class),
            1000.0,
            Provider::STRIPE
        );

        $charge->setStatus($status);

        return $charge;
    }
}
