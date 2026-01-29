<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminChargeController;

use App\Entity\CheckoutCharge;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusFailedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminChargesVoidTest extends FixtureAwareTestCase
{
    #[Test]
    public function voidWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE);

        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function voidWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function voidWhenCheckoutChargeNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_VOID]);
        $this->doRequest($charge->getId() + 1);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('wrongStatusChargeDataProvider')]
    public function voidWhenCheckoutChargeHasWrongStatusWillReturnResponseCode422(
        string $fixtureClass,
        string $fixtureReference
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_VOID]);
        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('chargeDataProvider')]
    public function voidWhenCheckoutChargeFoundWillReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_VOID]);
        $this->doRequest($charge->getId());

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function wrongStatusChargeDataProvider(): iterable
    {
        yield 'charge with status created' => [
            ChargeWithStatusCreatedAndManualProviderFixture::class,
            ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE,
        ];

        yield 'charge with status failed' => [
            ChargeWithStatusFailedAndStipeProviderFixture::class,
            ChargeWithStatusFailedAndStipeProviderFixture::REFERENCE,
        ];

        yield 'charge with status pending' => [
            ChargeWithStatusPendingAndStipeProviderFixture::class,
            ChargeWithStatusPendingAndStipeProviderFixture::REFERENCE,
        ];
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function chargeDataProvider(): iterable
    {
        yield 'charge with total_processing provider' => [
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class,
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::REFERENCE,
        ];

        yield 'charge with stripe provider' => [
            ChargeWithStatusAuthorizedAndStipeProviderFixture::class,
            ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE,
        ];

        yield 'charge with amex provider' => [
            ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::class,
            ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::REFERENCE,
        ];
    }

    private function doRequest(int $chargeId): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/admin/charges/%d/void', $chargeId)
        );
    }
}
