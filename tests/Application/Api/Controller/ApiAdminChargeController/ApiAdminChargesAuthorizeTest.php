<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminChargeController;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Security\Entity\Role;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAffirmProviderFailedFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAmexProviderFailedCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndAmexProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndArcPaymentsProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndPayntProviderAndDiscoverInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndPayntProviderAndMastercard3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndPayntProviderAndMastercardSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndPayntProviderAndVisa3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndPayntProviderAndVisaSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndIncorrectCvvCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndStripeProviderAndInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTPProviderAndDiscoverInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTPProviderAndMastercard3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTPProviderAndMastercardSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTPProviderAndVisa3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedAndTPProviderAndVisaSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusCreatedCardTerminalPaymentOptionAndStripeProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminChargesAuthorizeTest extends FixtureAwareTestCase
{
    private ?NextStepChargeContentService $chargeContentService = null;
    private ?NextStepChargeService $nextStepChargeService = null;
    private ?\Redis $redis = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->chargeContentService = $container->get(NextStepChargeContentService::class);
        $this->nextStepChargeService = $container->get(NextStepChargeService::class);
        $this->redis = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->redis->flushAll(false);

        $this->redis = null;
        $this->chargeContentService = null;
        $this->nextStepChargeService = null;

        parent::tearDown();
    }

    #[Test]
    public function testChargeWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doRequest($charge->getId(), $charge->getProvider()->value);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testChargeWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($charge->getId(), $charge->getProvider()->value);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testChargeWhenCheckoutChargeNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(ChargeWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_AUTHORIZE]);
        $this->doRequest($charge->getId() + 1, $charge->getProvider()->value);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('chargeDataProvider')]
    public function testChargeWhenCheckoutChargeFoundWillReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference,
        CheckoutChargeStatus $expectedStatus,
        bool $isNullProviderRefId = false,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_AUTHORIZE]);
        $this->doRequest($charge->getId(), $charge->getProvider()->value);

        self::assertResponseIsSuccessful();
        self::assertEquals($expectedStatus, $charge->getStatus());

        if (!$isNullProviderRefId) {
            self::assertNotNull($charge->getProviderRefId());
        }

        if ($charge->getStatus()->isAuthorized()) {
            self::assertNotNull($charge->getAuthorizedAt());
        }

        if ($charge->getStatus()->isOk()) {
            self::assertNotNull($charge->getCapturedAt());
        }
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('chargeWith3dsSecureDataProvider')]
    public function testChargeWhenCheckoutChargeWith3dsSecureWillReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference,
        CheckoutChargeStatus $expectedStatus,
        bool $isNullProviderRefId = false,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHARGE_AUTHORIZE]);
        $this->doRequest($charge->getId(), $charge->getProvider()->value);

        self::assertResponseIsSuccessful();
        self::assertEquals($expectedStatus, $charge->getStatus());

        if (!$isNullProviderRefId) {
            self::assertNotNull($charge->getProviderRefId());
        }

        $contentId = $this->nextStepChargeService->find($charge);
        self::assertNotNull($contentId);

        $nextStep = $this->chargeContentService->find($contentId);
        self::assertNotNull($nextStep);
    }

    /**
     * @return iterable<string, array{string, string, CheckoutChargeStatus}>
     */
    public static function chargeDataProvider(): iterable
    {
        yield 'charge with total_processing provider and visa successful friction' => [
            ChargeWithStatusCreatedAndTPProviderAndVisaSuccessfulCardFixture::class,
            ChargeWithStatusCreatedAndTPProviderAndVisaSuccessfulCardFixture::REFERENCE,
            CheckoutChargeStatus::AUTHORIZED,
        ];

        yield 'charge with total_processing provider and mastercard successful friction' => [
            ChargeWithStatusCreatedAndTPProviderAndMastercardSuccessfulCardFixture::class,
            ChargeWithStatusCreatedAndTPProviderAndMastercardSuccessfulCardFixture::REFERENCE,
            CheckoutChargeStatus::AUTHORIZED,
        ];

        yield 'charge with total_processing provider and discover invalid' => [
            ChargeWithStatusCreatedAndTPProviderAndDiscoverInvalidCardFixture::class,
            ChargeWithStatusCreatedAndTPProviderAndDiscoverInvalidCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
        ];

        yield 'charge with total_processing provider client exception' => [
            ChargeWithStatusCreatedAndTotalProcessingProviderFixture::class,
            ChargeWithStatusCreatedAndTotalProcessingProviderFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
            true,
        ];

        yield 'charge with stripe provider and incorrect cvv card' => [
            ChargeWithStatusCreatedAndStripeProviderAndIncorrectCvvCardFixture::class,
            ChargeWithStatusCreatedAndStripeProviderAndIncorrectCvvCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
        ];

        yield 'charge with stripe provider client exception' => [
            ChargeWithStatusCreatedAndStripeProviderAndInvalidCardFixture::class,
            ChargeWithStatusCreatedAndStripeProviderAndInvalidCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
            true,
        ];

        yield 'charge with stripe provider success card' => [
            ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture::class,
            ChargeWithStatusCreatedAndStripeProviderAndAmexSuccessCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
            true,
        ];

        yield 'charge with manual provider' => [
            ChargeWithStatusCreatedAndManualProviderFixture::class,
            ChargeWithStatusCreatedAndManualProviderFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
            true,
        ];

        yield 'charge with affirm provider' => [
            ChargeWithStatusCreatedAndAffirmProviderFixture::class,
            ChargeWithStatusCreatedAndAffirmProviderFixture::REFERENCE,
            CheckoutChargeStatus::AUTHORIZED,
        ];

        yield 'charge with affirm provider and filed result' => [
            ChargeWithStatusCreatedAndAffirmProviderFailedFixture::class,
            ChargeWithStatusCreatedAndAffirmProviderFailedFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
            true,
        ];

        yield 'charge with card terminal payment option and stipe provider' => [
            ChargeWithStatusCreatedCardTerminalPaymentOptionAndStripeProviderFixture::class,
            ChargeWithStatusCreatedCardTerminalPaymentOptionAndStripeProviderFixture::REFERENCE,
            CheckoutChargeStatus::OK,
        ];

        yield 'charge with amex provider without 3DS success card' => [
            ChargeWithStatusCreatedAndAmexProviderWithout3DSCardFixture::class,
            ChargeWithStatusCreatedAndAmexProviderWithout3DSCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
        ];

        yield 'charge with amex provider failed card' => [
            ChargeWithStatusCreatedAndAmexProviderFailedCardFixture::class,
            ChargeWithStatusCreatedAndAmexProviderFailedCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
        ];

        yield 'charge with paynt provider and visa successful friction' => [
            ChargeWithStatusCreatedAndPayntProviderAndVisaSuccessfulCardFixture::class,
            ChargeWithStatusCreatedAndPayntProviderAndVisaSuccessfulCardFixture::REFERENCE,
            CheckoutChargeStatus::AUTHORIZED,
        ];

        yield 'charge with paynt provider and mastercard successful friction' => [
            ChargeWithStatusCreatedAndPayntProviderAndMastercardSuccessfulCardFixture::class,
            ChargeWithStatusCreatedAndPayntProviderAndMastercardSuccessfulCardFixture::REFERENCE,
            CheckoutChargeStatus::AUTHORIZED,
        ];

        yield 'charge with paynt provider and discover invalid' => [
            ChargeWithStatusCreatedAndPayntProviderAndDiscoverInvalidCardFixture::class,
            ChargeWithStatusCreatedAndPayntProviderAndDiscoverInvalidCardFixture::REFERENCE,
            CheckoutChargeStatus::FAILED,
        ];
    }

    /**
     * @return iterable<string, array{string, string, CheckoutChargeStatus}>
     */
    public static function chargeWith3dsSecureDataProvider(): iterable
    {
        yield 'charge with total_processing provider and visa 3ds secure card' => [
            ChargeWithStatusCreatedAndTPProviderAndVisa3dsSecureCardFixture::class,
            ChargeWithStatusCreatedAndTPProviderAndVisa3dsSecureCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with total_processing provider and mastercard 3ds secure card' => [
            ChargeWithStatusCreatedAndTPProviderAndMastercard3dsSecureCardFixture::class,
            ChargeWithStatusCreatedAndTPProviderAndMastercard3dsSecureCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with stripe provider and mastercard 3ds secure card' => [
            ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture::class,
            ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with amex provider and 3DS success card' => [
            ChargeWithStatusCreatedAndAmexProvider3DSCardFixture::class,
            ChargeWithStatusCreatedAndAmexProvider3DSCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with paynt provider and visa 3ds secure card' => [
            ChargeWithStatusCreatedAndPayntProviderAndVisa3dsSecureCardFixture::class,
            ChargeWithStatusCreatedAndPayntProviderAndVisa3dsSecureCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with paynt provider and mastercard 3ds secure card' => [
            ChargeWithStatusCreatedAndPayntProviderAndMastercard3dsSecureCardFixture::class,
            ChargeWithStatusCreatedAndPayntProviderAndMastercard3dsSecureCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];

        yield 'charge with arc_payments provider and 3DS success card' => [
            ChargeWithStatusCreatedAndArcPaymentsProvider3DSCardFixture::class,
            ChargeWithStatusCreatedAndArcPaymentsProvider3DSCardFixture::REFERENCE,
            CheckoutChargeStatus::PENDING,
        ];
    }

    private function doRequest(int $chargeId, string $provider): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/admin/charges/%d/authorize', $chargeId),
            [
                'provider' => $provider,
            ]
        );
    }
}
