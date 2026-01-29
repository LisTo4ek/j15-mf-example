<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Authorize\Provider;

use App\Domain\Charge\Service\Authorize\Provider\NetBanxTerminalAuthorizeService;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\AuthorizeResultDto;
use App\Domain\Dto\TransactionDto;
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
use App\Entity\Enum\TransactionStatus;
use App\Entity\PaymentCard;
use App\Provider\NetBanx\Command\PaymentCommand;
use App\Provider\NetBanx\Dto\NetBanxResultDto;
use App\Provider\NetBanx\NetBanxService;
use App\Provider\NetBanx\Response\NetBanxStatus;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CardTerminalNetBanxAuthorizeServiceTest extends TestCase
{
    private const string CARDHOLDER_NAME = 'test_name';
    private const string NUMBER_HASH = 'some_number_hash';
    private const string EXP_MONTH_HASH = 'some_exp_month_hash';
    private const string EXP_YEAR_HASH = 'some_exp_year_hash';
    private const string CVV_HASH = 'some_cvv_hash';
    private const string EMAIL = 'some_test_email';

    private NetBanxService|MockObject|null $providerService = null;
    private CardCryptService|MockObject|null $cardCryptService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->providerService = self::createMock(NetBanxService::class);
        $this->cardCryptService = self::createMock(CardCryptService::class);
    }

    protected function tearDown(): void
    {
        $this->providerService = null;
        $this->cardCryptService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('supportedChargeDataProvider')]
    public function testHasSupportWhenProviderIsNetBanxWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge, Provider::NET_BANX);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notNetBanxProviderDataProvider')]
    public function testHasSupportWhenProviderNotNetBanxWillReturnFalse(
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
    public function testAuthorizeWillCallProviderServicePurchaseAndReturnAuthorizeResultDto(): void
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

        $netBanxStatus = NetBanxStatus::PENDING;
        $providerRefId = 'test_provider_ref_id';
        $declineReason = 'test_decline_reason';

        $netBanxResultDto = NetBanxResultDto::create(
            $netBanxStatus,
            $providerRefId,
            $declineReason,
            $charge->getAmount()
        );

        $this->providerService->expects(self::once())
            ->method('purchase')
            ->with(self::isInstanceOf(PaymentCommand::class))
            ->willReturn($netBanxResultDto);

        $transactionStatus = TransactionStatus::PENDING;

        $service = $this->createService();

        $result = $service->authorize($charge);

        self::assertInstanceOf(AuthorizeResultDto::class, $result);
        self::assertCount(1, $result->transactions);

        $transaction = $result->transactions[0];

        self::assertInstanceOf(TransactionDto::class, $transaction);
        self::assertEquals($transactionStatus, $transaction->status);
        self::assertEquals($charge->getAmount(), $transaction->amount);
        self::assertEquals($providerRefId, $transaction->providerRefId);
        self::assertEquals($declineReason, $transaction->declineReason);
    }

    /**
     * @return iterable<int, array{Provider, PaymentOption}>
     */
    public static function notNetBanxProviderDataProvider(): iterable
    {
        foreach (PaymentOption::cases() as $paymentOption) {
            if (PaymentOption::CARD_TERMINAL === $paymentOption) {
                continue;
            }

            foreach (Provider::cases() as $provider) {
                if (Provider::NET_BANX === $provider) {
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
            static fn (CardTerminalNetBanxAuthorizeServiceTest $test) => $test->createCharge(),
        ];

        yield 'with payment option CARD_TOKEN_TERMINAL and charge type PAYMENT' => [
            static fn (CardTerminalNetBanxAuthorizeServiceTest $test) => $test->createCharge(
                Provider::NET_BANX,
                PaymentOption::CARD_TOKEN_TERMINAL
            ),
        ];
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::NET_BANX,
        PaymentOption $paymentOption = PaymentOption::CARD_TERMINAL,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment($paymentOption),
            1000.0,
            $provider,
            CheckoutChargeType::PAYMENT
        );
        $charge->setOrderReference(Uuid::v4()->toRfc4122());

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', 120);
        $charge->getCheckout()->getContact()->setEmail(self::EMAIL);

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(
        PaymentOption $paymentOption = PaymentOption::CARD_TERMINAL,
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

    private function createService(): NetBanxTerminalAuthorizeService
    {
        return new NetBanxTerminalAuthorizeService(
            $this->providerService,
            $this->cardCryptService,
        );
    }
}
