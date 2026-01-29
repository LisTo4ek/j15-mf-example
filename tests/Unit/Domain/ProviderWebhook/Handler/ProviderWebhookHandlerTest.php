<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Handler;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Handler\ProviderWebhookHandler;
use App\Domain\ProviderWebhook\Message\ProviderWebhookMessage;
use App\Domain\ProviderWebhook\Service\NotificationProcessor;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\Provider;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ProviderWebhookHandlerTest extends TestCase
{
    /** @var array<ProviderWebhookServiceInterface>|null */
    private ?array $services = null;
    private NotificationProcessor|MockObject|null $notificationProcessor = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->services = [];
        $this->notificationProcessor = self::createMock(NotificationProcessor::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->services = null;
        $this->notificationProcessor = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function testInvokeWhenNoServicesWillDoNothing(
        Provider $provider,
    ): void {
        $handler = $this->createHandler();

        $message = $this->createMessage($provider, self::createMock(RequestInterface::class));

        $this->notificationProcessor->expects(self::never())
            ->method('process');

        $handler($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function testInvokeWhenServiceReturnNullWillDoNothing(
        Provider $provider,
    ): void {
        $request = self::createMock(RequestInterface::class);
        $message = $this->createMessage($provider, $request);

        $service = self::createMock(ProviderWebhookServiceInterface::class);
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

        $handler($message);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenChargeFoundWillProcessIt(): void
    {
        $request = self::createMock(RequestInterface::class);
        $provider = Provider::STRIPE;

        $message = $this->createMessage($provider, $request);

        $externalId = 'test_external_id';

        $dto = ProviderWebhookDto::create($externalId);

        $service = self::createMock(ProviderWebhookServiceInterface::class);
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
            ->with($provider, $dto, true);

        $handler = $this->createHandler();

        $handler($message);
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

    private function createHandler(): ProviderWebhookHandler
    {
        return new ProviderWebhookHandler(
            $this->services,
            $this->notificationProcessor,
            $this->logger,
        );
    }

    private function createMessage(Provider $provider, RequestInterface $request): ProviderWebhookMessage
    {
        return ProviderWebhookMessage::create(
            $provider,
            $request
        );
    }
}
