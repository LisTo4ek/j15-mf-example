<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\StripeTerminalAuthorizeService;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\NextStepDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutContact;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\PaymentCard;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeResultDto;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CardTerminalStripeAuthorizeServiceTest extends TestCase
{
    private const string CARDHOLDER_NAME = 'test_name';
    private const string NUMBER_HASH = 'some_number_hash';
    private const string EXP_MONTH_HASH = 'some_exp_month_hash';
    private const string EXP_YEAR_HASH = 'some_exp_year_hash';
    private const string CVV_HASH = 'some_cvv_hash';
    private const string EMAIL = 'some_test_email';

    private CardCryptService|MockObject|null $cardCryptService = null;
    private StripeFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cardCryptService = self::createMock(CardCryptService::class);
        $this->flow = self::createMock(StripeFlow::class);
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
    public function testHasSupportWhenProviderIsStripeWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge, Provider::STRIPE);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notStripeProviderDataProvider')]
    public function testHasSupportWhenProviderNotStripeWillReturnFalse(
        Provider $provider,
        PaymentOption $paymentOption,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider, $paymentOption);

        $result = $providerCharging->hasSupport($charge, $provider);

        self::assertFalse($result);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testAuthorizeWillCallStripeFlowAuthorizeAndReturnAuthorizeResultDto(): void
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

        $threeDSecureStatus = null;

        $stripeResultDto = StripeResultDto::create(
            status: StripePaymentIntentStatus::REQUIRES_CONFIRMATION,
            id: 'testRefId',
            amount: $charge->getAmount(),
            amountCaptured: $charge->getAmount(),
            nextStep: $nextStep,
            threeDSecureStatus: $threeDSecureStatus
        );

        $this->flow->expects(self::once())
            ->method('purchase')
            ->with($charge, $cardDetailsDto, self::isType('array'))
            ->willReturn($stripeResultDto);

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertInstanceOf(AuthorizeResultDto::class, $result);
        self::assertNull($result->nextStep);
        self::assertNull($result->threeDSecureStatus);
    }

    /**
     * @return iterable<array{0: Provider, 1: PaymentOption}>
     */
    public static function notStripeProviderDataProvider(): iterable
    {
        foreach (PaymentOption::cases() as $paymentOption) {
            if (PaymentOption::CARD_TERMINAL === $paymentOption) {
                continue;
            }

            foreach (Provider::cases() as $provider) {
                if (Provider::STRIPE === $provider) {
                    continue;
                }

                yield [$provider, $paymentOption];
            }
        }
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function supportedChargeDataProvider(): iterable
    {
        yield 'with payment option CARD_TERMINAL and charge type PAYMENT' => [
            static fn(CardTerminalStripeAuthorizeServiceTest $test) => $test->createCharge(),
        ];

        yield 'with payment option CARD_TOKEN_TERMINAL and charge type PAYMENT' => [
            static fn(CardTerminalStripeAuthorizeServiceTest $test) => $test->createCharge(
                Provider::STRIPE,
                PaymentOption::CARD_TOKEN_TERMINAL
            ),
        ];

        yield 'with payment option CARD_TERMINAL and charge type CARD_VALIDATION' => [
            static fn(CardTerminalStripeAuthorizeServiceTest $test) => $test->createCharge(
                Provider::STRIPE,
                PaymentOption::CARD_TERMINAL,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];

        yield 'with payment option CARD_TOKEN_TERMINAL and charge type CARD_VALIDATION' => [
            static fn(CardTerminalStripeAuthorizeServiceTest $test) => $test->createCharge(
                Provider::STRIPE,
                PaymentOption::CARD_TOKEN_TERMINAL,
                CheckoutChargeType::CARD_VALIDATION
            ),
        ];
    }

    private function createService(): StripeTerminalAuthorizeService
    {
        return new StripeTerminalAuthorizeService(
            $this->cardCryptService,
            $this->flow,
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::STRIPE,
        PaymentOption $paymentOption = PaymentOption::CARD_TERMINAL,
        CheckoutChargeType $chargeType = CheckoutChargeType::PAYMENT,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment($paymentOption),
            1000.0,
            $provider,
            $chargeType
        );
        $charge->setOrderReference(Uuid::v4()->toRfc4122());

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', 101);
        $charge->getCheckout()->getContact()->setEmail(self::EMAIL);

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

        $checkout->method('getContact')
            ->willReturn(new CheckoutContact($checkout));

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
}
