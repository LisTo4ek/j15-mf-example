<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\PayntCheckStatusService;
use App\Domain\Charge\Service\Provider\Tp\TpCheckStatusProcessor;
use App\Domain\Dto\CheckResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Provider\Paynt\PayntQueryService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class PayntCheckStatusServiceTest extends TestCase
{
    private PayntQueryService|MockObject|null $provider = null;
    private TpCheckStatusProcessor|MockObject|null $tpStatusService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->provider = self::createMock(PayntQueryService::class);
        $this->tpStatusService = self::createMock(TpCheckStatusProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->provider = null;
        $this->tpStatusService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsPayntWillReturnTrue(): void
    {
        $charge = $this->createCharge('');

        $result = $this->createService()->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notPayntProviderDataProvider')]
    public function testHasSupportWhenProviderNotPayntWillReturnFalse(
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
    public function testCheckStatus(): void
    {
        $charge = $this->createCharge('some_ref_id');

        $dto = CheckResultDto::create();
        $this->tpStatusService->expects(self::once())
            ->method('checkStatus')
            ->with(self::equalTo($this->provider), self::equalTo($charge))
            ->willReturn($dto);

        $result = $this->createService()->checkStatus($charge);

        self::assertEquals($dto, $result);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notPayntProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::PAYNT === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): PayntCheckStatusService
    {
        return new PayntCheckStatusService(
            $this->provider,
            $this->tpStatusService,
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        ?string $providerTransactionId,
        Provider $provider = Provider::PAYNT
    ): CheckoutCharge {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->method('getPaymentOption')->willReturn(PaymentOption::CARD);
        $charge = new CheckoutCharge(
            $payment,
            1000.0,
            $provider
        );

        $charge->setOrderReference($providerTransactionId);

        return $charge;
    }
}
