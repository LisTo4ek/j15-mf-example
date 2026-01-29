<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutStatus;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCanceledAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndManualPaymentsFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndNotEqualsChargeSumPaymentsFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndPaymentsFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use App\Tests\DataFixtures\ProviderRule\CardValidationViaStripeFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiCheckoutsChargeTest extends FixtureAwareTestCase
{
    #[Test]
    public function chargeWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function chargeWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    public function chargeWhenCheckoutNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_CHARGE]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    #[DataProvider('wrongStatusForChargeFixtureDataProvider')]
    public function chargeWhenCheckoutFoundButHasWrongStatusWillReturnResponseCode422(
        string $checkoutFixtureClassName,
        string $reference,
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_CHARGE]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function chargeWhenSumChargeAmountNotEqualsCheckoutAmountWillReturnResponseCode422(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndNotEqualsChargeSumPaymentsFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndNotEqualsChargeSumPaymentsFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_CHARGE]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        /** @var Checkout|null $checkout */
        $checkout = $checkoutRepository->find($checkout->getId());

        if (!$checkout) {
            self::fail('Checkout has not find!');
        }

        self::assertEquals(CheckoutStatus::CREATED, $checkout->getStatus());

        /** @var CheckoutPayment[] $payments */
        $payments = $checkout->getPayments();

        foreach ($payments as $payment) {
            self::assertEmpty($payment->getCharges()->toArray());
        }
    }

    #[Test]
    public function chargeWillCreateChargesAndReturnResponseCode200(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndPaymentsFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndPaymentsFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_CHARGE]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseIsSuccessful();

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        /** @var Checkout|null $checkout */
        $checkout = $checkoutRepository->find($checkout->getId());

        if (!$checkout) {
            self::fail('Checkout has not find!');
        }

        self::assertEquals(CheckoutStatus::INITIALIZED, $checkout->getStatus());

        /** @var CheckoutPayment[] $payments */
        $payments = $checkout->getPayments();

        foreach ($payments as $payment) {
            self::assertNotEmpty($payment->getCharges()->toArray());
        }
    }

    #[Test]
    public function chargeWhenAutoIsTrueAndRecognizedManualProviderWillCreateCardValidationCharge(): void
    {
        $this->addFixture(CardValidationViaStripeFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedAndManualPaymentsFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndManualPaymentsFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_CHARGE]);
        $this->doRequest($checkout->getId()->toRfc4122(), ['auto' => 1]);

        self::assertResponseIsSuccessful();

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        /** @var Checkout|null $checkout */
        $checkout = $checkoutRepository->find($checkout->getId());

        if (!$checkout) {
            self::fail('Checkout has not find!');
        }

        self::assertEquals(CheckoutStatus::PENDING, $checkout->getStatus());

        /** @var CheckoutPayment[] $payments */
        $payments = $checkout->getPayments();

        foreach ($payments as $payment) {
            self::assertNotEmpty($payment->getCharges()->toArray());

            if ($payment->getPaymentOption()->isCard()) {
                self::assertNotEmpty($payment->getCardValidation());

                $cardValidationCharge = null;
                foreach ($payment->getCharges() as $charge) {
                    if ($charge->getType()->isCardValidation()) {
                        $cardValidationCharge = $charge;
                    }
                }

                self::assertNotNull($cardValidationCharge);
            }
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function wrongStatusForChargeFixtureDataProvider(): iterable
    {
        yield 'with status INITIALIZED' => [
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::class,
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE,
        ];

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
     * @param array<string, mixed> $getParams
     */
    private function doRequest(string $checkoutId, array $getParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/checkouts/%s/charge?%s', $checkoutId, \http_build_query($getParams))
        );
    }
}
