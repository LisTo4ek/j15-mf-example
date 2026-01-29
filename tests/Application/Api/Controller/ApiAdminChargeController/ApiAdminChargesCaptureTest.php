<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminChargeController;

use App\Entity\CheckoutCharge;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusFailedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminChargesCaptureTest extends FixtureAwareTestCase
{
    #[Test]
    public function testCaptureWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedAndStipeProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE);

        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testCaptureWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    public function testCaptureWhenCheckoutChargeNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_CAPTURE]);
        $this->doRequest($charge->getId() + 1);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('wrongStatusChargeDataProvider')]
    public function testCaptureWhenCheckoutChargeHasWrongStatusWillReturnResponseCode422(
        string $fixtureClass,
        string $fixtureReference
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_CAPTURE]);
        $this->doRequest($charge->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('wrongAmountChargeDataProvider')]
    public function testCaptureWhenCheckoutChargeHasWrongAmountWillReturnResponseCode412(
        string $fixtureClass,
        string $fixtureReference,
        int $amount
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_CAPTURE]);
        $this->doRequest($charge->getId(), [
            'amount' => $amount,
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('chargeDataProvider')]
    public function testCaptureWhenCheckoutChargeFoundWillReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference,
        ?int $amount
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_CAPTURE]);
        $this->doRequest(
            $charge->getId(),
            null !== $amount ? ['amount' => $amount] : []
        );

        self::assertResponseIsSuccessful();

        self::assertNotNull($charge->getCapturedAt());
    }

    /**
     * @return iterable<string, array<int, string>>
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
     * @return iterable<string, array<string|int|null>>
     */
    public static function chargeDataProvider(): iterable
    {
        yield 'charge with total_processing provider' => [
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class,
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::REFERENCE,
            null,
        ];

        yield 'charge with total_processing provider and 100' => [
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class,
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::REFERENCE,
            100,
        ];

        yield 'charge with stripe provider' => [
            ChargeWithStatusAuthorizedAndStipeProviderFixture::class,
            ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE,
            null,
        ];

        yield 'charge with affirm provider' => [
            ChargeWithStatusAuthorizedAndAffirmProviderFixture::class,
            ChargeWithStatusAuthorizedAndAffirmProviderFixture::REFERENCE,
            null,
        ];

        yield 'charge with amex provider with 3DS' => [
            ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::class,
            ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::REFERENCE,
            null,
        ];

        yield 'charge with amex provider without 3DS' => [
            ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture::class,
            ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture::REFERENCE,
            null,
        ];

        yield 'charge with amex provider without 3DS and 5000' => [
            ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture::class,
            ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture::REFERENCE,
            50000,
        ];

        // TODO
        //        yield 'charge with arc payments provider with 3DS' => [
        //            ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::class,
        //            ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::REFERENCE,
        //            null
        //        ];

        // TODO
        //        yield 'charge with arc payments provider without 3DS' => [
        //            ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture::class,
        //            ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture::REFERENCE,
        //            null
        //        ];
    }

    /**
     * @return iterable<string, array{string, string, int}>
     */
    public static function wrongAmountChargeDataProvider(): iterable
    {
        yield 'charge with total_processing provider and 0' => [
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::class,
            ChargeWithStatusAuthorizedAndTotalProcessingProviderFixture::REFERENCE,
            0,
        ];

        yield 'charge with stripe provider and -1' => [
            ChargeWithStatusAuthorizedAndStipeProviderFixture::class,
            ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE,
            -1,
        ];

        yield 'charge with affirm provider and -555' => [
            ChargeWithStatusAuthorizedAndAffirmProviderFixture::class,
            ChargeWithStatusAuthorizedAndAffirmProviderFixture::REFERENCE,
            -555,
        ];
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(int $chargeId, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/admin/charges/%d/capture', $chargeId),
            $bodyParams
        );
    }
}
