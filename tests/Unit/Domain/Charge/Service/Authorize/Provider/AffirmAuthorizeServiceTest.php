<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\AffirmAuthorizeService;
use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Dto\AuthorizeResultDto;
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

final class AffirmAuthorizeServiceTest extends TestCase
{
    private const string ORDER_ID = 'test_order_id';
    private const string AFFIRM_CHECKOUT_ID = 'affirm_checkout_id';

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
    #[DataProvider('supportedChargeDataProvider')]
    public function testHasSupportWhenProviderIsAffirmWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge, Provider::AFFIRM);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notAffirmProviderDataProvider')]
    public function testHasSupportWhenProviderNotAffirmWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge, $provider);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     * @throws ProviderConfigurationException
     * @throws ProviderConstraintViolationException
     */
    #[Test]
    public function testAuthorizeWillCallAffirmFlowAuth(): void
    {
        $charge = $this->createCharge();

        $providerRefId = 'test_provider_ref_id';
        $declineReason = 'test_decline_reason';

        $transactionDto = new TransactionDto(
            type: TransactionType::AUTHORIZATION,
            status: TransactionStatus::PENDING,
            amount: $charge->getAmount(),
            providerRefId: $providerRefId,
            declineReason: $declineReason,
            processedAt: new \DateTimeImmutable(),
        );

        $dto = AuthorizeResultDto::create([$transactionDto]);

        $this->flow->expects(self::once())
            ->method('authorize')
            ->with($charge)
            ->willReturn($dto);

        $result = $this->createService()->authorize($charge);

        self::assertSame($dto, $result);
    }

    /**
     * @return iterable<string, array<Provider>>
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

    /**
     * @return iterable<string, array<callable>>
     */
    public static function supportedChargeDataProvider(): iterable
    {
        yield 'with payment option AFFIRM and charge type PAYMENT' => [
            static fn(AffirmAuthorizeServiceTest $test) => $test->createCharge(),
        ];
    }

    private function createService(): AffirmAuthorizeService
    {
        return new AffirmAuthorizeService(
            $this->flow,
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::AFFIRM,
    ): CheckoutCharge {
        $providerAccount = new ProviderAccount();
        $providerAccount->setProvider($provider);
        $providerAccount->setAccount('test');
        $providerAccount->setSettings([]);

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
            $this->createAffirmPayment()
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

    private function createAffirmPayment(): PaymentAffirm
    {
        return new PaymentAffirm(
            self::ORDER_ID,
            self::AFFIRM_CHECKOUT_ID,
        );
    }
}
