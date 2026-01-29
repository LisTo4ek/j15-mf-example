<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\AmexCheckStatusService;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\Provider;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\PaymentCard;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class AmexCheckStatusServiceTest extends TestCase
{
    private const string CARDHOLDER_NAME = 'test_name';
    private const string NUMBER_HASH = 'some_number_hash';
    private const string EXP_MONTH_HASH = 'some_exp_month_hash';
    private const string EXP_YEAR_HASH = 'some_exp_year_hash';
    private const string CVV_HASH = 'some_cvv_hash';

    private AmexFlow|MockObject|null $flow = null;
    private CardCryptService|MockObject|null $cardCryptService = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(AmexFlow::class);
        $this->cardCryptService = self::createMock(CardCryptService::class);
    }

    public function tearDown(): void
    {
        $this->flow = null;
        $this->cardCryptService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsAmexWillReturnTrue(): void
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
    #[DataProvider('notAmexProviderDataProvider')]
    public function testHasSupportWhenProviderNotAmexWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenProviderRetrieveAndAuthorizeReturnNullWillReturnNull(): void
    {
        $charge = $this->createCharge();

        $cardDetailsDto = $this->createCardDetailsDto();

        $this->cardCryptService->expects(self::once())
            ->method('decryptCardData')
            ->willReturn($cardDetailsDto);

        $this->flow->expects(self::once())
            ->method('retrieveAndAuthorize')
            ->with($charge, $cardDetailsDto, self::isType('array'))
            ->willReturn(null);

        $checker = $this->createService();

        $result = $checker->checkStatus($charge);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenProviderReturnNotFoundResultWillReturnCheckResultDtoWithNotFound(): void
    {
        $charge = $this->createCharge();

        $cardDetailsDto = $this->createCardDetailsDto();

        $this->cardCryptService->expects(self::once())
            ->method('decryptCardData')
            ->willReturn($cardDetailsDto);

        $resultDto = AmexResultDto::create(AmexOrderStatus::FAILED, AmexAuthenticationStatus::FAILED, notFound: true);

        $this->flow->expects(self::once())
            ->method('retrieveAndAuthorize')
            ->with($charge, $cardDetailsDto, self::isType('array'))
            ->willReturn($resultDto);

        $checker = $this->createService();

        $result = $checker->checkStatus($charge);

        self::assertInstanceOf(CheckResultDto::class, $result);
        self::assertTrue($result->notFound);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenProviderReturnResultWillReturnCheckResultDto(): void
    {
        $charge = $this->createCharge();

        $cardDetailsDto = $this->createCardDetailsDto();

        $this->cardCryptService->expects(self::once())
            ->method('decryptCardData')
            ->willReturn($cardDetailsDto);

        $resultDto = AmexResultDto::create(AmexOrderStatus::AUTHORIZED, AmexAuthenticationStatus::SUCCESSFUL);
        $transactionDto = new TransactionDto(
            TransactionType::AUTHORIZATION,
            TransactionStatus::SUCCESS,
            1000.0,
            'test_ref_id'
        );

        $this->flow->expects(self::once())
            ->method('retrieveAndAuthorize')
            ->with($charge, $cardDetailsDto, self::isType('array'))
            ->willReturnCallback(
                static function (
                    CheckoutCharge $charge,
                    CardDetailsDto $cardDetailsDto,
                    array &$transactions,
                ) use (
                    $resultDto,
                    $transactionDto
                ): AmexResultDto {
                    $transactions[] = $transactionDto;

                    return $resultDto;
                },
            );

        $checker = $this->createService();

        $result = $checker->checkStatus($charge);

        self::assertInstanceOf(CheckResultDto::class, $result);
        self::assertCount(1, $result->transactions);
        self::assertSame($transactionDto, $result->transactions[0]);
        self::assertSame(ThreeDSecureStatus::AUTHENTICATED, $result->threeDSecureStatus);
        self::assertNull($result->nextStep);
        self::assertFalse($result->notFound);
    }

    /**
     * @return iterable<string, array{Provider}>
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
     * @throws Exception
     */
    private function createCharge(Provider $provider = Provider::AMEX): CheckoutCharge
    {
        return new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(): CheckoutPayment
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);

        $checkoutPayment->method('getPaymentCard')
            ->willReturn($this->createPaymentCard());

        $checkoutPayment->method('getCurrency')
            ->willReturn(Currency::USD);

        return $checkoutPayment;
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

    private function createCardDetailsDto(): CardDetailsDto
    {
        return CardDetailsDto::create(
            self::CARDHOLDER_NAME,
            self::NUMBER_HASH,
            self::EXP_MONTH_HASH,
            self::EXP_YEAR_HASH,
            self::CVV_HASH,
            CryptoProvider::AWS_KMS
        );
    }

    private function createService(): AmexCheckStatusService
    {
        return new AmexCheckStatusService(
            $this->flow,
            $this->cardCryptService
        );
    }
}
