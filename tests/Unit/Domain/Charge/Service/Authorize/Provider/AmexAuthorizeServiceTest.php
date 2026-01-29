<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\AmexAuthorizeService;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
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
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class AmexAuthorizeServiceTest extends TestCase
{
    private const string CARDHOLDER_NAME = 'test_name';
    private const string NUMBER_HASH = 'some_number_hash';
    private const string EXP_MONTH_HASH = 'some_exp_month_hash';
    private const string EXP_YEAR_HASH = 'some_exp_year_hash';
    private const string CVV_HASH = 'some_cvv_hash';

    private CardCryptService|MockObject|null $cardCryptService = null;
    private AmexFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cardCryptService = self::createMock(CardCryptService::class);
        $this->flow = self::createMock(AmexFlow::class);
    }

    protected function tearDown(): void
    {
        $this->cardCryptService = null;
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('supportedChargeDataProvider')]
    public function testHasSupportWhenProviderIsAmexWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge, Provider::AMEX);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notAmexProviderDataProvider')]
    public function testHasSupportWhenProviderNotAmexWillReturnFalse(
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
    public function testAuthorizeWillCallAmexFlowAuthenticateAndAuthorizeAndReturnAuthorizeResultDto(): void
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

        $amexAuthenticationStatus = AmexAuthenticationStatus::SUCCESSFUL;

        $amexResultDto = AmexResultDto::create(
            AmexOrderStatus::PENDING,
            $amexAuthenticationStatus,
            'testProviderRefId',
            null,
            $charge->getAmount(),
            $nextStep,
        );

        $this->flow->expects(self::once())
            ->method('authenticateAndAuthorize')
            ->with($charge, $cardDetailsDto, self::isType('array'))
            ->willReturn($amexResultDto);

        $threeDStatus = ThreeDSecureStatus::AUTHENTICATED;

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertInstanceOf(AuthorizeResultDto::class, $result);
        self::assertSame($threeDStatus, $result->threeDSecureStatus);
        self::assertSame($nextStep, $result->nextStep);
    }

    /**
     * @return iterable<string, array<Provider>>
     */
    public static function notAmexProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::AMEX === $provider) {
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
        yield 'with payment option CARD and charge type PAYMENT' => [
            static fn (AmexAuthorizeServiceTest $test) => $test->createCharge(),
        ];

        yield 'with payment option CARD_TOKEN and charge type PAYMENT' => [
            static fn (AmexAuthorizeServiceTest $test) => $test->createCharge(
                Provider::AMEX,
                PaymentOption::CARD_TOKEN
            ),
        ];

        yield 'with payment option CARD and charge type CARD_VALIDATION' => [
            static fn (AmexAuthorizeServiceTest $test) => $test->createCharge(
                Provider::AMEX,
                PaymentOption::CARD,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];

        yield 'with payment option CARD_TOKEN and charge type CARD_VALIDATION' => [
            static fn (AmexAuthorizeServiceTest $test) => $test->createCharge(
                Provider::AMEX,
                PaymentOption::CARD_TOKEN,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::AMEX,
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

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', 100);

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(
        PaymentOption $paymentOption,
    ): CheckoutPayment {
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
            CardBrand::LASER,
            '1234',
            CryptoProvider::PLAIN,
        );
    }

    private function createService(): AmexAuthorizeService
    {
        return new AmexAuthorizeService(
            $this->cardCryptService,
            $this->flow
        );
    }
}
