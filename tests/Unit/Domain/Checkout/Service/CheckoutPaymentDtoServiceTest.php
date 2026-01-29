<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Dto\AffirmDetailsDto;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Dto\CardTokenDetailsDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\PointsDetailsDto;
use App\Domain\Checkout\Dto\VoucherDetailsDto;
use App\Domain\Checkout\Service\CheckoutPaymentDtoService;
use App\Domain\Checkout\Service\CheckoutPaymentTokenService;
use App\Domain\Helper\CardHelper;
use App\Domain\Service\Crypto\CardCryptService;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\PaymentOption;
use App\Entity\Points;
use App\Repository\Points\PointsRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutPaymentDtoServiceTest extends TestCase
{
    private CardCryptService|MockObject|null $cryptoService = null;
    private CheckoutPaymentTokenService|MockObject|null $tokenService = null;
    private PointsRepository|MockObject|null $pointsRepository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cryptoService = self::createMock(CardCryptService::class);
        $this->tokenService = self::createMock(CheckoutPaymentTokenService::class);
        $this->pointsRepository = self::createMock(PointsRepository::class);
    }

    protected function tearDown(): void
    {
        $this->cryptoService = null;
        $this->tokenService = null;
        $this->pointsRepository = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('paymentOptionWithCardDataProvider')]
    public function testPreparePaymentsWhenCheckoutPaymentDtoContainsCardDetails(
        PaymentOption $paymentOption,
    ): void {
        $cardNumber = '371449635398431';
        $cardDetails = $this->createCardDetails($cardNumber);
        $payments = [$this->createCheckoutPaymentDto($paymentOption, 1.0, null, $cardDetails)];

        $encryptedCardDetails = CardDetailsDto::create(
            $cardDetails->cardholderName,
            $cardDetails->cardNumber,
            $cardDetails->cardExpMonth,
            $cardDetails->cardExpYear,
            $cardDetails->cardSecurityCode,
            $cardDetails->cryptoProvider
        )
            ->withCardBrand(CardHelper::recognizeBrand($cardNumber))
            ->withLast4Digits(CardHelper::getLast4Number($cardNumber));

        $this->cryptoService->expects(self::once())
            ->method('encryptCardData')
            ->willReturn($encryptedCardDetails);

        $this->tokenService->expects(self::never())
            ->method('findByToken');

        $this->pointsRepository->expects(self::never())
            ->method('findActive');

        $service = $this->createService();

        $result = $service->preparePayments($payments);

        self::assertContainsOnlyInstancesOf(CheckoutPaymentDto::class, $result);
        self::assertCount(1, $result);

        $cardDetails = $result[0]->cardDetails;

        self::assertEquals($encryptedCardDetails, $cardDetails);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testPreparePaymentsWhenCheckoutPaymentDtoContainsCardToken(): void
    {
        $token = 'test_token';
        $cvv = '123';

        $payments = [
            $this->createCheckoutPaymentDto(
                PaymentOption::CARD_TOKEN,
                1.0,
                null,
                null,
                null,
                $this->cardTokenDetailsDto($token, $cvv),
            ),
        ];

        $this->cryptoService->expects(self::never())
            ->method('encryptCardData');

        $this->pointsRepository->expects(self::never())
            ->method('findActive');

        $createdFromCheckoutPayment = self::createMock(CheckoutPayment::class);

        $this->tokenService->expects(self::once())
            ->method('findByToken')
            ->with($token)
            ->willReturn($createdFromCheckoutPayment);

        $service = $this->createService();

        $result = $service->preparePayments($payments);

        self::assertContainsOnlyInstancesOf(CheckoutPaymentDto::class, $result);
        self::assertCount(1, $result);

        $createdFrom = $result[0]->createdFrom;

        self::assertEquals($createdFromCheckoutPayment, $createdFrom);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testPreparePaymentsWhenCheckoutPaymentDtoContainsPoints(): void
    {
        $pointsType = 'amex';

        $payments = [
            $this->createCheckoutPaymentDto(
                PaymentOption::POINTS,
                1.0,
                $this->createPointsDetails($pointsType),
            ),
        ];

        $this->cryptoService->expects(self::never())
            ->method('encryptCardData');

        $this->tokenService->expects(self::never())
            ->method('findByToken');

        $points = self::createMock(Points::class);
        $points->expects(self::once())
            ->method('getRate')
            ->willReturn(1.0);

        $this->pointsRepository->expects(self::once())
            ->method('findActive')
            ->with($pointsType)
            ->willReturn($points);

        $service = $this->createService();

        $result = $service->preparePayments($payments);

        self::assertContainsOnlyInstancesOf(CheckoutPaymentDto::class, $result);
        self::assertCount(1, $result);

        $amount = $result[0]->amount;

        self::assertEquals(1.0, $amount);
    }

    private function createService(): CheckoutPaymentDtoService
    {
        return new CheckoutPaymentDtoService(
            $this->cryptoService,
            $this->pointsRepository,
            $this->tokenService,
        );
    }

    public function createCheckoutPaymentDto(
        PaymentOption $paymentOption,
        float $amount = 0.0,
        ?PointsDetailsDto $pointsDetails = null,
        ?CardDetailsDto $cardDetails = null,
        ?AffirmDetailsDto $affirmDetails = null,
        ?CardTokenDetailsDto $cardTokenDetails = null,
        ?VoucherDetailsDto $voucherDetailsDto = null,
        ?CheckoutPayment $createdFrom = null,
    ): CheckoutPaymentDto {
        return CheckoutPaymentDto::create(
            $paymentOption,
            $amount,
            $pointsDetails,
            $cardDetails,
            $affirmDetails,
            $cardTokenDetails,
            $voucherDetailsDto,
            null,
            $createdFrom,
        );
    }

    private function createCardDetails(string $number): CardDetailsDto
    {
        return CardDetailsDto::create(
            'test cardHolder',
            $number,
            '05',
            '2025',
            '123',
            CryptoProvider::AWS_KMS
        );
    }

    private function cardTokenDetailsDto(string $token, ?string $cvv): CardTokenDetailsDto
    {
        return CardTokenDetailsDto::create($token, $cvv);
    }

    // TODO: add tests for voucher details

    private function createPointsDetails(string $type): PointsDetailsDto
    {
        return new PointsDetailsDto(1, $type);
    }

    /**
     * @return iterable<string, array{PaymentOption}>
     */
    public static function paymentOptionWithCardDataProvider(): iterable
    {
        yield 'with payment option CARD' => [
            PaymentOption::CARD,
        ];

        yield 'with payment option CARD_TERMINAL' => [
            PaymentOption::CARD_TERMINAL,
        ];
    }
}
