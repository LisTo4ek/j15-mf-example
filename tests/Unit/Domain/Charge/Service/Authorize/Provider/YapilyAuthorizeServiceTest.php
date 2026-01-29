<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\YapilyAuthorizeService;
use App\Domain\Charge\Service\Provider\Yapily\YapilyFlow;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class YapilyAuthorizeServiceTest extends TestCase
{
    private YapilyFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(YapilyFlow::class);
    }

    protected function tearDown(): void
    {
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('hasSupportDataProvider')]
    public function testHasSupport(
        Provider $provider,
        PaymentOption $paymentOption,
        CheckoutChargeType $type,
        bool $expected,
    ): void {
        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getPaymentOption')->willReturn($paymentOption);
        $charge->method('getType')->willReturn($type);

        $service = $this->createService();

        $result = $service->hasSupport($charge, $provider);

        self::assertEquals($expected, $result);
    }

    /**
     * @return iterable<array{Provider, PaymentOption, CheckoutChargeType, bool}>
     */
    public static function hasSupportDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            foreach (PaymentOption::cases() as $paymentOption) {
                foreach (CheckoutChargeType::cases() as $type) {
                    yield [
                        $provider,
                        $paymentOption,
                        $type,
                        Provider::YAPILY === $provider
                        && PaymentOption::PAY_BY_BANK === $paymentOption
                        && CheckoutChargeType::PAYMENT === $type,
                    ];
                }
            }
        }
    }

    /**
     * @throws \Throwable
     */
    public function testAuthorizeWhenNoHostedUrlWillReturnNullUrl(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $result = YapilyResultDto::create(
            status: YapilyStatus::DECLINED,
        );

        $this->flow
            ->expects(self::once())
            ->method('pay')
            ->with($charge, [])
            ->willReturn($result);

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertCount(0, $result->transactions);
        self::assertNull($result->nextStep);
        self::assertFalse($result->notFound);
        self::assertNull($result->threeDSecureStatus);
    }

    /**
     * @throws \Throwable
     */
    public function testAuthorizeWhenProviderHostedUrlWillReturnResultWithUrl(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);
        $url = 'http://example.com';

        $result = YapilyResultDto::create(
            status: YapilyStatus::PENDING,
            hostedUrl: $url,
        );

        $this->flow
            ->expects(self::once())
            ->method('pay')
            ->with($charge, [])
            ->willReturn($result);

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertCount(0, $result->transactions);
        self::assertSame('GET', $result->nextStep->method);
        self::assertSame($url, $result->nextStep->content);
        self::assertFalse($result->notFound);
        self::assertNull($result->threeDSecureStatus);
    }

    private function createService(): YapilyAuthorizeService
    {
        return new YapilyAuthorizeService($this->flow);
    }
}
