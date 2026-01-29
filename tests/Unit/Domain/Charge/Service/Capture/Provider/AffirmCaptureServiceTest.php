<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\Provider\AffirmCaptureService;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Currency;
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

class AffirmCaptureServiceTest extends TestCase
{
    private const string ORDER_ID = 'test_order_id';
    private const string AFFIRM_CHECKOUT_ID = 'test_checkout_id';

    private AffirmFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(AffirmFlow::class);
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
    public function testHasSupportWhenProviderIsAffirmWillReturnTrue(): void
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
    #[DataProvider('noAffirmProviderDataProvider')]
    public function testHasSupportWhenProviderNotAffirmWillReturnFalse(
        ?Provider $provider,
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
    public function testCapture(): void
    {
        $charge = $this->createCharge();
        $amount = $charge->getAmount() - 1.0;

        $transactionDto = new TransactionDto(
            type: TransactionType::CAPTURE,
            status: TransactionStatus::PENDING,
            amount: $amount,
        );

        $dto = CaptureResultDto::create([$transactionDto]);

        $this->flow->expects(self::once())
            ->method('capture')
            ->with($charge, $amount)
            ->willReturn($dto);

        $result = $this->createService()->capture($charge, $amount);

        self::assertSame($dto, $result);
    }

    /**
     * @return iterable<array<?Provider>>
     */
    public static function noAffirmProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::AFFIRM === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }

        yield 'with provider null' => [
            null,
        ];
    }

    private function createService(): AffirmCaptureService
    {
        return new AffirmCaptureService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        ?Provider $provider = Provider::AFFIRM,
    ): CheckoutCharge {
        if ($provider) {
            $providerAccount = new ProviderAccount();
            $providerAccount->setProvider($provider);
            $providerAccount->setAccount('test');
            $providerAccount->setSettings([]);
        } else {
            $providerAccount = null;
        }

        $charge = new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );

        $charge->setProviderAccount($providerAccount);
        $charge->setOrderReference(self::ORDER_ID);

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(): CheckoutPayment
    {
        return new CheckoutPayment(
            $this->createCheckout(),
            PaymentOption::AFFIRM,
            1000.0,
            null,
            null,
            null,
            new PaymentAffirm(self::ORDER_ID, self::AFFIRM_CHECKOUT_ID)
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckout(): Checkout
    {
        $checkout = self::createMock(Checkout::class);

        $checkout->method('getCurrency')
            ->willReturn(Currency::USD);

        return $checkout;
    }
}
