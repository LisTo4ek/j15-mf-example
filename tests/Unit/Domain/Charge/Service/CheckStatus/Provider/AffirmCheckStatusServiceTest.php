<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\AffirmCheckStatusService;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\PaymentAffirm;
use App\Entity\ProviderAccount;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class AffirmCheckStatusServiceTest extends TestCase
{
    private AffirmFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(AffirmFlow::class);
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
    public function hasSupportWhenProviderIsAffirmWillReturnTrue(): void
    {
        $providerCharging = $this->createService();
        $charge = $this->createCharge();

        $result = $providerCharging->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notAffirmProviderDataProvider')]
    public function hasSupportWhenProviderNotAffirmWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function testCheck(): void
    {
        $charge = $this->createCharge();

        $transactionDto = new TransactionDto(
            type: TransactionType::CAPTURE,
            status: TransactionStatus::SUCCESS,
        );

        $dto = CheckResultDto::create([$transactionDto]);

        $this->flow->expects(self::once())
            ->method('check')
            ->with($charge)
            ->willReturn($dto);

        $result = $this->createService()->checkStatus($charge);

        self::assertSame($dto, $result);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notAffirmProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::AFFIRM === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): AffirmCheckStatusService
    {
        return new AffirmCheckStatusService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(Provider $provider = Provider::AFFIRM): CheckoutCharge
    {
        $providerAccount = new ProviderAccount();
        $providerAccount->setProvider($provider);
        $providerAccount->setAccount('test');
        $providerAccount->setSettings([]);

        $charge = new CheckoutCharge(
            $this->createCheckoutPayment(),
            2000.0,
            $provider
        );

        $charge->setProviderAccount($providerAccount);
        $charge->setOrderReference('test_order_id');

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(): CheckoutPayment
    {
        return new CheckoutPayment(
            self::createMock(Checkout::class),
            PaymentOption::AFFIRM,
            999.09,
            null,
            null,
            null,
            new PaymentAffirm('test_order_id', 'test_affirm_checkout_id')
        );
    }
}
