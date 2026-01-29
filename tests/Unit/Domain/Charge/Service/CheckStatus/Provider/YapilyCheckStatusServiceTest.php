<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\YapilyCheckStatusService;
use App\Domain\Charge\Service\Provider\Yapily\YapilyFlow;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class YapilyCheckStatusServiceTest extends TestCase
{
    private YapilyFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->flow = $this->createMock(YapilyFlow::class);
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
    #[DataProvider('checkStatusProvider')]
    public function testHasSupport(
        Provider $provider,
        bool $expected,
    ): void {
        $providerAccount = $this->createMock(ProviderAccount::class);
        $providerAccount->method('getProvider')->willReturn($provider);

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getProviderAccount')->willReturn($providerAccount);

        $service = $this->createService();

        self::assertEquals($expected, $service->hasSupport($charge));
    }

    /**
     * @return iterable<int, array{Provider, bool}>
     */
    public static function checkStatusProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            yield [
                $provider,
                Provider::YAPILY === $provider,
            ];
        }
    }

    /**
     * @throws \Throwable
     */
    public function testCheckStatusWhenNoResultWillReturnNull(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $this->flow->expects(self::once())
            ->method('check')
            ->with($charge, self::isType('array'))
            ->willReturn(null);

        $service = $this->createService();

        $result = $service->checkStatus($charge);

        self::assertNull($result);
    }

    /**
     * @throws \Throwable
     */
    public function testCheckStatusWhenResultWillReturnCheckResult(): void
    {
        $charge = $this->createMock(CheckoutCharge::class);

        $result = YapilyResultDto::create(
            status: YapilyStatus::DECLINED
        );

        $this->flow->expects(self::once())
            ->method('check')
            ->with($charge, self::isType('array'))
            ->willReturn($result);

        $service = $this->createService();

        $result = $service->checkStatus($charge);

        self::assertFalse($result->notFound);
        self::assertNull($result->threeDSecureStatus);
        self::assertNull($result->nextStep);
    }

    private function createService(): YapilyCheckStatusService
    {
        return new YapilyCheckStatusService(
            $this->flow,
        );
    }
}
