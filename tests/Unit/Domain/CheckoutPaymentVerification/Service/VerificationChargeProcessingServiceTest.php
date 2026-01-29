<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\CheckoutPaymentVerification\Service;

use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\CheckoutPaymentVerification\Service\VerificationChargeProcessingService;
use App\Entity\CheckoutCharge;
use App\Service\Link\VerificationLinkGeneratorService;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class VerificationChargeProcessingServiceTest extends TestCase
{
    private VerificationLinkGeneratorService|MockObject|null $linkGenerator = null;
    private AuthorizeService|MockObject|null $authorizeService = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->linkGenerator = self::createMock(VerificationLinkGeneratorService::class);
        $this->authorizeService = self::createMock(AuthorizeService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->linkGenerator = null;
        $this->authorizeService = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWillAuthorizeCharge(): void
    {
        $contentId = Uuid::v4()->toRfc4122();
        $charge = self::createMock(CheckoutCharge::class);
        $testLink = 'test_url';

        $this->linkGenerator->expects(self::once())
            ->method('generate')
            ->with($contentId)
            ->willReturn($testLink);

        $this->authorizeService->expects(self::once())
            ->method('authorize')
            ->with($charge, null, $testLink)
            ->willReturn(true);

        $service = $this->createService();

        $result = $service->process($charge, $contentId);

        self::assertTrue($result);
    }

    private function createService(): VerificationChargeProcessingService
    {
        return new VerificationChargeProcessingService(
            $this->linkGenerator,
            $this->authorizeService,
            $this->logger,
        );
    }
}
