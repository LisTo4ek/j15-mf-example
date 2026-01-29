<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Link;

use App\Service\Link\NextStepLinkGeneratorService;
use App\Webhook\Route\WebhookRoute;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;

final class NextStepLinkGeneratorServiceTest extends TestCase
{
    private RouterInterface|MockObject|null $router = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->router = self::createMock(RouterInterface::class);
    }

    protected function tearDown(): void
    {
        $this->router = null;

        parent::tearDown();
    }

    #[Test]
    #[DataProvider('getData')]
    public function testGenerateWillGenerateNextStepLink(
        bool $forceHttps,
        string $url,
        string $expectedUrl,
    ): void {
        $contentId = 'test_content_id';

        $this->router->expects(self::once())
            ->method('generate')
            ->with(
                WebhookRoute::NEXT_STEP,
                ['contentId' => $contentId],
                UrlGeneratorInterface::ABSOLUTE_URL
            )->willReturn($url);

        $service = $this->createService($forceHttps);

        $result = $service->generate($contentId);

        self::assertEquals($expectedUrl, $result);
    }

    /**
     * @return iterable<array{bool, string, string}>
     */
    public static function getData(): iterable
    {
        yield [false, 'http://test.com', 'http://test.com'];
        yield [false, 'https://test.com', 'https://test.com'];
        yield [true, 'http://test.com', 'https://test.com'];
        yield [true, 'https://test.com', 'https://test.com'];
    }

    private function createService(bool $forceHttps): NextStepLinkGeneratorService
    {
        return new NextStepLinkGeneratorService($this->router, $forceHttps);
    }
}
