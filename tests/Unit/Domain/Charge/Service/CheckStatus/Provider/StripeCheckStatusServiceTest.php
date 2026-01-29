<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\StripeCheckStatusService;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeResultDto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class StripeCheckStatusServiceTest extends TestCase
{
    private StripeFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(StripeFlow::class);
    }

    public function tearDown(): void
    {
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsStripeWillReturnTrue(): void
    {
        $charge = $this->createCharge('');

        $result = $this->createService()->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notStripeProviderDataProvider')]
    public function testHasSupportWhenProviderNotStripeWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge('refId', $provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusProcessing(): void
    {
        $providerRefId = 'test_provider_id';
        $charge = $this->createCharge('some_ref_id');

        $dto = StripeResultDto::create(StripePaymentIntentStatus::PROCESSING, $providerRefId);
        $this->flow->expects(self::once())
            ->method('check')
            ->with(self::equalTo($charge), self::equalTo([]))
            ->willReturn($dto);

        $result = $this->createService()->checkStatus($charge);

        self::assertNotNull($result);
        self::assertNull($result->threeDSecureStatus);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusNotFound(): void
    {
        $charge = $this->createCharge('some_ref_id');

        $dto = StripeResultDto::create(StripePaymentIntentStatus::PROCESSING);
        $this->flow->expects(self::once())
            ->method('check')
            ->with(self::equalTo($charge), self::equalTo([]))
            ->willReturn($dto);

        $result = $this->createService()->checkStatus($charge);

        self::assertNotNull($result);
        self::assertTrue($result->notFound);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notStripeProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::STRIPE === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): StripeCheckStatusService
    {
        return new StripeCheckStatusService(
            $this->flow,
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        ?string $providerTransactionId,
        Provider $provider = Provider::STRIPE
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createMock(CheckoutPayment::class),
            1000.0,
            $provider
        );

        $charge->setOrderReference($providerTransactionId);

        return $charge;
    }
}
