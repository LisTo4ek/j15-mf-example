<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\TpAuthorizeService;
use App\Domain\Charge\Service\Provider\Paynt\PayntFlow;
use App\Domain\Charge\Service\Provider\Tp\TpThreeDSecureStatusMatcher;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\NextStepDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\PaymentCard;
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\Entity\TpPaymentType;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class TotalProcessingAuthorizeServiceTest extends TestCase
{
    private const string CARDHOLDER_NAME = 'test_name';
    private const string NUMBER_HASH = 'some_number_hash';
    private const string EXP_MONTH_HASH = 'some_exp_month_hash';
    private const string EXP_YEAR_HASH = 'some_exp_year_hash';
    private const string CVV_HASH = 'some_cvv_hash';

    private CardCryptService|MockObject|null $cardCryptService = null;
    private TpThreeDSecureStatusMatcher|MockObject|null $threeDSecureStatusMatcher = null;
    private PayntFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cardCryptService = self::createMock(CardCryptService::class);
        $this->threeDSecureStatusMatcher = self::createMock(TpThreeDSecureStatusMatcher::class);
        $this->flow = self::createMock(PayntFlow::class);
    }

    protected function tearDown(): void
    {
        $this->cardCryptService = null;
        $this->threeDSecureStatusMatcher = null;
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('supportedChargeDataProvider')]
    public function testHasSupportWhenProviderIsTotalProcessingWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge, Provider::TOTAL_PROCESSING);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notTotalProcessingProviderDataProvider')]
    public function testHasSupportWhenProviderNotTotalProcessingWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge, $provider);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWillCallTPFlowAuthorizeAndReturnAuthorizeResultDto(): void
    {
        $charge = $this->createCharge();

        $cardDetailsDto = CardDetailsDto::create(
            self::CARDHOLDER_NAME,
            self::NUMBER_HASH,
            self::EXP_MONTH_HASH,
            self::EXP_YEAR_HASH,
            self::CVV_HASH,
            CryptoProvider::PLAIN,
        );

        $this->cardCryptService->expects(self::once())
            ->method('decryptCardData')
            ->with($cardDetailsDto)
            ->willReturn($cardDetailsDto);

        $nextStep = NextStepDto::create('testMethod', 'testContent', true);

        $eci = 'testEci';

        $stripeResultDto = TpResultDto::create(
            TpPaymentCode::PENDING,
            TpPaymentType::PRE_AUTHORIZATION,
            'testProviderRefId',
            null,
            null,
            $charge->getAmount(),
            $eci,
            $nextStep,
        );

        $this->flow->expects(self::once())
            ->method('authorize')
            ->with($charge, $cardDetailsDto, true, self::isType('array'))
            ->willReturn($stripeResultDto);

        $threeDStatus = ThreeDSecureStatus::AUTHENTICATED;

        $this->threeDSecureStatusMatcher->expects(self::once())
            ->method('matchStatus')
            ->with($eci)
            ->willReturn($threeDStatus);

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertInstanceOf(AuthorizeResultDto::class, $result);
        self::assertSame($threeDStatus, $result->threeDSecureStatus);
        self::assertSame($nextStep, $result->nextStep);
    }

    /**
     * @return iterable<string, array<?Provider>>
     */
    public static function notTotalProcessingProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::TOTAL_PROCESSING === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function supportedChargeDataProvider(): iterable
    {
        yield 'with payment option CARD and charge type PAYMENT' => [
            static fn (TotalProcessingAuthorizeServiceTest $test) => $test->createCharge(),
        ];

        yield 'with payment option CARD_TOKEN and charge type PAYMENT' => [
            static fn (TotalProcessingAuthorizeServiceTest $test) => $test->createCharge(
                Provider::TOTAL_PROCESSING,
                PaymentOption::CARD_TOKEN
            ),
        ];

        yield 'with payment option CARD and charge type CARD_VALIDATION' => [
            static fn (TotalProcessingAuthorizeServiceTest $test) => $test->createCharge(
                Provider::TOTAL_PROCESSING,
                PaymentOption::CARD,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];

        yield 'with payment option CARD_TOKEN and charge type CARD_VALIDATION' => [
            static fn (TotalProcessingAuthorizeServiceTest $test) => $test->createCharge(
                Provider::TOTAL_PROCESSING,
                PaymentOption::CARD_TOKEN,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];
    }

    private function createService(): TpAuthorizeService
    {
        return new TpAuthorizeService(
            $this->cardCryptService,
            $this->threeDSecureStatusMatcher,
            $this->flow,
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::TOTAL_PROCESSING,
        PaymentOption $paymentOption = PaymentOption::CARD,
        CheckoutChargeType $chargeType = CheckoutChargeType::PAYMENT,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment($paymentOption),
            1000.0,
            $provider,
            $chargeType
        );
        $charge->setOrderReference(Uuid::v4()->toRfc4122());

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', 150);

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(PaymentOption $paymentOption): CheckoutPayment
    {
        return new CheckoutPayment(
            $this->createCheckout(),
            $paymentOption,
            1000.0,
            null,
            $this->createPaymentCard(),
            null,
            null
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

    private function createPaymentCard(): PaymentCard
    {
        return new PaymentCard(
            self::CARDHOLDER_NAME,
            self::NUMBER_HASH,
            self::EXP_MONTH_HASH,
            self::EXP_YEAR_HASH,
            self::CVV_HASH,
            CardBrand::AMEX,
            '1234',
            CryptoProvider::PLAIN,
        );
    }
}
