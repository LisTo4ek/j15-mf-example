<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminCheckoutController;

use App\Entity\Checkout;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminCheckoutInfoTest extends FixtureAwareTestCase
{
    #[Test]
    public function infoWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function infoWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    public function infoWhenCheckoutNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_INFO]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    #[DataProvider('checkoutDataProvider')]
    public function infoWhenCheckoutFoundWillReturnResponseCode200(
        string $checkoutFixtureClassName,
        string $reference
    ): void {
        $this->addFixture($checkoutFixtureClassName);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference($reference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_INFO]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array<int, string>>
     */
    public static function checkoutDataProvider(): iterable
    {
        yield 'full fill checkout' => [
            CheckoutWithStatusInitializedWithFullDataFixture::class,
            CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE,
        ];

        yield 'checkout with status created' => [
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE,
        ];
    }

    private function doRequest(string $checkoutId): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/api/admin/checkouts/%s', $checkoutId)
        );
    }
}
