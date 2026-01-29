<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCanceledAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiCheckoutsDeleteTest extends FixtureAwareTestCase
{
    #[Test]
    public function deleteWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function deleteWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    public function deleteWhenCheckoutNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_DELETE]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    #[DataProvider('wrongStatusForDeleteFixtureDataProvider')]
    public function deleteWhenCheckoutFoundButHasWrongStatusWillReturnResponseCode422(
        string $checkoutFixtureClassName,
        string $reference
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_DELETE]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    #[DataProvider('validStatusForDeleteFixtureDataProvider')]
    public function deleteWillReturnResponseCode200(
        string $checkoutFixtureClassName,
        string $reference
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_CHECKOUT_DELETE]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseIsSuccessful();

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        $checkout = $checkoutRepository->find($checkout->getId());

        if (!$checkout) {
            self::fail('Checkout has not find!');
        }

        self::assertEquals(CheckoutStatus::CANCELED, $checkout->getStatus());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function wrongStatusForDeleteFixtureDataProvider(): iterable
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
     * @return iterable<string, array{string}>
     */
    public static function validStatusForDeleteFixtureDataProvider(): iterable
    {
        yield 'with status CREATED' => [
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE,
        ];

        yield 'with status INITIALIZED' => [
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::class,
            CheckoutWithStatusInitializedAndCurrencyUsdFixture::REFERENCE,
        ];
    }

    private function doRequest(string $checkoutId): void
    {
        $this->client->request(
            Request::METHOD_DELETE,
            \sprintf('/api/checkouts/%s', $checkoutId)
        );
    }
}
