<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController;

use App\Api\Mapping\ApiMoneyMapper;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentAffirm;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Entity\PaymentPromoCode;
use App\Entity\PaymentVoucher;
use App\Repository\Points\PointsRepository;
use App\Security\Entity\Role;
use App\Tests\Application\Api\Controller\ApiCheckoutController\TestData\CheckoutUpdateTestData;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCanceledAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use App\Tests\Mock\Service\Crypto\MockCryptoService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiCheckoutsUpdateTest extends ApiCheckoutTestCase
{
    private ?PointsRepository $pointsRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->pointsRepository = $container->get(PointsRepository::class);
    }

    protected function tearDown(): void
    {
        $this->pointsRepository = null;

        parent::tearDown();
    }

    #[Test]
    public function testUpdateWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testUpdateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testUpdateWhenCheckoutNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_UPDATE]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $requestData
     */
    #[Test]
    #[DataProvider('wrongRequestDataProvider')]
    public function testUpdateWhenCheckoutFoundButRequestIsInvalidWillReturnResponseCodeNotSuccessful(
        array $requestData,
        int $expectedCode,
    ): void {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_UPDATE]);
        $this->doRequest($checkout->getId()->toRfc4122(), $requestData);

        self::assertResponseStatusCodeSame($expectedCode);
    }

    #[Test]
    #[DataProvider('wrongStatusForUpdateFixtureDataProvider')]
    public function testUpdateWhenCheckoutFoundButHasWrongStatusWillReturnResponseCode422(
        string $checkoutFixtureClassName,
        string $reference,
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_UPDATE]);
        $this->doRequest($checkout->getId()->toRfc4122(), ['amount' => 122]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function testUpdateWhenCheckoutFoundPassPaymentsButPaymentOptionsNotValidWillReturnResponseCode422(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_UPDATE]);
        $this->doRequest($checkout->getId()->toRfc4122(), CheckoutUpdateTestData::getPayments());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function testUpdateWillUpdateCheckoutsAndReturnResponseCode200(
        string $checkoutFixtureClassName,
        string $reference,
        array $bodyParams,
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);
        $original = clone $checkout;

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_UPDATE]);
        $this->doRequest($checkout->getId()->toRfc4122(), $bodyParams);

        self::assertResponseIsSuccessful();

        $this->validateCheckout($bodyParams, $original, $checkout);
    }

    /**
     * @return iterable<string, array<string>>
     */
    public static function wrongStatusForUpdateFixtureDataProvider(): iterable
    {
        yield 'with status PENDING' => [
            CheckoutWithStatusPendingAndCurrencyUsdFixture::class,
            CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE,
        ];

        yield 'with status OK' => [
            CheckoutWithStatusOkAndCurrencyUsdFixture::class,
            CheckoutWithStatusOkAndCurrencyUsdFixture::REFERENCE,
        ];

        yield 'with status CANCELED' => [
            CheckoutWithStatusCanceledAndCurrencyUsdFixture::class,
            CheckoutWithStatusCanceledAndCurrencyUsdFixture::REFERENCE,
        ];
    }

    /**
     * @return iterable<string, array<int|string, mixed>>
     */
    public static function wrongRequestDataProvider(): iterable
    {
        yield 'with empty billing_contact' => [
            ['billing_contact' => []],
            Response::HTTP_PRECONDITION_FAILED,
        ];

        yield 'with wrong points quantity' => [
            [
                'payments' => [
                    [
                        'payment_option' => PaymentOption::POINTS->value,
                        'points_details' => [
                            'quantity' => 1,
                            'type' => 'amex',
                        ],
                    ],
                ],
            ],
            Response::HTTP_UNPROCESSABLE_ENTITY,
        ];

        yield 'with wrong points type' => [
            [
                'payments' => [
                    [
                        'payment_option' => PaymentOption::POINTS->value,
                        'points_details' => [
                            'quantity' => 100000,
                            'type' => 'test',
                        ],
                    ],
                ],
            ],
            Response::HTTP_PRECONDITION_FAILED,
        ];

        yield 'with wrong item amount' => [
            [
                'items' => [
                    [
                        'amount' => 10000.0,
                        'type' => CheckoutItemType::FLIGHT->value,
                        'description' => 'updated ticket 123',
                    ],
                    [
                        'amount' => -3000.0,
                        'type' => CheckoutItemType::INSURANCE->value,
                        'description' => 'updated protection 003',
                    ],
                ],
            ],
            Response::HTTP_PRECONDITION_FAILED,
        ];

        yield 'with wrong total item amount' => [
            [
                'items' => [
                    [
                        'amount' => -10000.0,
                        'amount_diff' => true,
                        'type' => CheckoutItemType::FLIGHT->value,
                        'description' => 'updated ticket 123',
                    ],
                    [
                        'amount' => 3000.0,
                        'type' => CheckoutItemType::INSURANCE->value,
                        'description' => 'updated protection 003',
                    ],
                ],
            ],
            Response::HTTP_UNPROCESSABLE_ENTITY,
        ];
    }

    /**
     * @return iterable<string, array<int, mixed>>
     */
    public static function validRequestDataProvider(): iterable
    {
        foreach (CheckoutUpdateTestData::getTestData() as $setName => $set) {
            yield "$setName and checkout status CREATED" => [
                CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
                CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE,
                $set,
            ];
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateCheckout(array $inputParams, Checkout $original, Checkout $checkout): void
    {
        $this->validateCheckoutAmount($inputParams, $original, $checkout);
        $this->validatePayments($inputParams, $original, $checkout);
        $this->validateTrip($inputParams, $original, $checkout);
        $this->validateBillingContact($inputParams, $original, $checkout);
        $this->validateBillingAddress($inputParams, $original, $checkout);
        $this->validateItems($inputParams, $original, $checkout);
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validatePayments(array $inputParams, Checkout $original, Checkout $checkout): void
    {
        if (isset($inputParams['payments'])) {
            $payments = $checkout->getPayments();
            self::assertSameSize($inputParams['payments'], $payments);

            foreach ($inputParams['payments'] as $inputPayment) {
                /** @var CheckoutPayment $payment */
                $payment = $payments->current();
                if (isset($inputPayment['amount'])) {
                    self::assertEquals($inputPayment['amount'], ApiMoneyMapper::toApiMoney($payment->getAmount()));
                }
                self::assertEquals($inputPayment['payment_option'], $payment->getPaymentOption()->value);

                if ($payment->getPaymentOption()->isCard() || $payment->getPaymentOption()->isCardTerminal()) {
                    self::assertNotNull($payment->getPaymentCard());
                    $this->validateCardDetails($inputPayment['card_details'], $payment->getPaymentCard());
                } elseif ($payment->getPaymentOption()->isPoints()) {
                    self::assertNotNull($payment->getPaymentPoints());

                    $points = $this->pointsRepository->findActive($payment->getPaymentPoints()->getType());
                    $expectedAmount = \round($inputPayment['points_details']['quantity'] * $points->getRate(), 2);

                    self::assertEqualsWithDelta($expectedAmount, $payment->getAmount(), 0.001);
                    $this->validatePointsDetails($inputPayment['points_details'], $payment->getPaymentPoints());
                } elseif ($payment->getPaymentOption()->isAffirm()) {
                    self::assertNotNull($payment->getPaymentAffirm());
                    $this->validateAffirmDetails($inputPayment['affirm_details'], $payment->getPaymentAffirm());
                } elseif ($payment->getPaymentOption()->isVoucher()) {
                    self::assertNotNull($payment->getPaymentVoucher());
                    $this->validateVoucherDetails($inputPayment['voucher_details'], $payment->getPaymentVoucher());
                } elseif ($payment->getPaymentOption()->isPromoCode()) {
                    self::assertNotNull($payment->getPaymentPromoCode());
                    $this->validatePromoCodeDetails(
                        $inputPayment['promo_code_details'],
                        $payment->getPaymentPromoCode()
                    );
                }

                $payments->next();
            }
        } else {
            self::assertSame($original->getPayments()->toArray(), $checkout->getPayments()->toArray());
        }
    }

    /**
     * @param array<string, mixed> $inputPayment
     */
    private function validateCardDetails(array $inputPayment, PaymentCard $paymentCard): void
    {
        self::assertEquals(
            $inputPayment['cardholder_name'],
            $paymentCard->getCardholderName()
        );
        self::assertEquals(
            $inputPayment['card_number'] . MockCryptoService::ENCRYPT_SUFFIX,
            $paymentCard->getNumberHash()
        );
        self::assertEquals(
            $inputPayment['card_exp_month'] . MockCryptoService::ENCRYPT_SUFFIX,
            $paymentCard->getExpMonthHash()
        );
        self::assertEquals(
            $inputPayment['card_exp_year'] . MockCryptoService::ENCRYPT_SUFFIX,
            $paymentCard->getExpYearHash()
        );
        self::assertEquals(
            $inputPayment['card_security_code'] . MockCryptoService::ENCRYPT_SUFFIX,
            $paymentCard->getCvvHash()
        );
        self::assertEquals($inputPayment['card_brand'], $paymentCard->getBrand());
        self::assertEquals($inputPayment['last_4_digits'], $paymentCard->getLast4Digits());
    }

    /**
     * @param array<string, mixed> $inputPayment
     */
    private function validatePointsDetails(array $inputPayment, PaymentPoints $paymentPoints): void
    {
        self::assertEquals($inputPayment['quantity'], $paymentPoints->getQuantity());
        self::assertEquals($inputPayment['type'], $paymentPoints->getType());
    }

    /**
     * @param array<string, mixed> $inputPayment
     */
    private function validateAffirmDetails(array $inputPayment, PaymentAffirm $paymentAffirm): void
    {
        self::assertEquals($inputPayment['order_id'], $paymentAffirm->getOrderId());
        self::assertEquals($inputPayment['checkout_id'], $paymentAffirm->getAffirmCheckoutId());
    }

    /**
     * @param array<string, mixed> $inputPayment
     */
    private function validateVoucherDetails(array $inputPayment, PaymentVoucher $paymentVoucher): void
    {
        self::assertEquals($inputPayment['code'], $paymentVoucher->getCode());
    }

    /**
     * @param array<string, mixed> $inputPayment
     */
    private function validatePromoCodeDetails(array $inputPayment, PaymentPromoCode $paymentPromoCode): void
    {
        self::assertEquals($inputPayment['code'], $paymentPromoCode->getCode());
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(string $checkoutId, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_PATCH,
            \sprintf('/api/checkouts/%s', $checkoutId),
            $bodyParams
        );
    }
}
