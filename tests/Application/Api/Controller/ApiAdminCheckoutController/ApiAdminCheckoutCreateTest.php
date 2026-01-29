<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminCheckoutController;

use App\Entity\Checkout;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\IdempotencyKey;
use App\Security\Entity\Role;
use App\Tests\Application\Api\Controller\ApiCheckoutController\ApiCheckoutTestCase;
use App\Tests\Application\Api\Controller\ApiCheckoutController\TestData\CheckoutCreateTestData;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\IdempotencyKey\IdempotencyKeyCheckoutFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminCheckoutCreateTest extends ApiCheckoutTestCase
{
    #[Test]
    public function testCreateWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testCreateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testCreateWhenUserAuthenticateButRequestIsInvalidWillReturnResponseCode412(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_CREATE]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function testCreateWillCreateNewCheckoutsAndReturnResponseCode200(
        array $bodyParams,
    ): void {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_CREATE]);
        $this->doRequest($bodyParams);

        self::assertResponseIsSuccessful();

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        $checkout = $checkoutRepository->findOneBy(['locale' => $bodyParams['locale']]);

        if (!$checkout) {
            self::fail('Checkout has not created!');
        }

        self::validateCheckout($bodyParams, $checkout);
    }

    #[Test]
    public function testCreateWhenPassIdempotencyKeyNotExistWillCreateIdempotencyEntity(): void
    {
        $bodyParams = CheckoutCreateTestData::getTestData()['with only mandatory parameters'];
        $idempotencyKey = Uuid::v6()->toRfc4122();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_CREATE]);
        $this->doRequest($bodyParams, ['HTTP_IDEMPOTENCY_KEY' => $idempotencyKey]);

        self::assertResponseIsSuccessful();

        $idempotencyRepository = $this->em->getRepository(IdempotencyKey::class);
        $idempotencyKey = $idempotencyRepository->find($idempotencyKey);

        self::assertInstanceOf(IdempotencyKey::class, $idempotencyKey);

        $checkoutRepository = $this->em->getRepository(Checkout::class);
        $checkout = $checkoutRepository->findOneBy(['locale' => $bodyParams['locale']]);

        self::assertEquals(IdempotencyKeyEntityName::CHECKOUT, $idempotencyKey->getEntityName());
        self::assertEquals($checkout->getId()->toRfc4122(), $idempotencyKey->getEntityId());
    }

    #[Test]
    public function testCreateWhenPassIdempotencyKeyExistWillReturnExistCheckoutEntity(): void
    {
        $this->addFixture(IdempotencyKeyCheckoutFixture::class);
        $this->executeFixtures();

        $bodyParams = CheckoutCreateTestData::getTestData()['with only mandatory parameters'];
        $idempotencyKey = Uuid::fromString(IdempotencyKeyCheckoutFixture::ID);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_CREATE]);
        $this->doRequest($bodyParams, ['HTTP_IDEMPOTENCY_KEY' => $idempotencyKey]);

        self::assertResponseIsSuccessful();

        $checkoutRepository = $this->em->getRepository(Checkout::class);
        $checkout = $checkoutRepository->findOneBy(['locale' => $bodyParams['locale']]);

        self::assertNull($checkout);

        $response = \json_decode($this->client->getResponse()->getContent(), true);

        /** @var Checkout $checkingCheckout */
        $checkingCheckout = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        self::assertEquals($checkingCheckout->getId()->toRfc4122(), $response['id']);
    }

    /**
     * @return iterable<string, array<int, mixed>>
     */
    public static function validRequestDataProvider(): iterable
    {
        foreach (CheckoutCreateTestData::getTestData() as $setName => $set) {
            yield $setName => [$set];
        }
    }

    /**
     * @param array<string, mixed> $bodyParams
     * @param array<string, mixed> $server
     */
    private function doRequest(array $bodyParams = [], array $server = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            '/api/admin/checkouts',
            $bodyParams,
            $server
        );
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateCheckout(array $inputParams, Checkout $checkout): void
    {
        self::assertEquals($inputParams['locale'], $checkout->getLocale());
        self::assertEquals($inputParams['ip'], $checkout->getIp());
        self::assertEquals($inputParams['currency'], $checkout->getCurrency()->value);

        $this->validateCheckoutAmount($inputParams, null, $checkout);
        $this->validateRefId($inputParams, $checkout);
        $this->validateFlowType($inputParams, $checkout);
        $this->validateRevenue($inputParams, $checkout);
        $this->validateCustomer($inputParams, $checkout);
        $this->validateTrip($inputParams, null, $checkout);
        $this->validateBillingContact($inputParams, null, $checkout);
        $this->validateBillingAddress($inputParams, null, $checkout);
        $this->validateItems($inputParams, null, $checkout);
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateRefId(array $inputParams, Checkout $checkout): void
    {
        if (isset($inputParams['ref_id'])) {
            self::assertEquals($inputParams['ref_id'], $checkout->getRefId());
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateFlowType(array $inputParams, Checkout $checkout): void
    {
        if (isset($inputParams['flow_type'])) {
            self::assertEquals($inputParams['flow_type'], $checkout->getFlowType()->value);
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateRevenue(array $inputParams, Checkout $checkout): void
    {
        if (isset($inputParams['is_revenue'])) {
            self::assertEquals($inputParams['is_revenue'], $checkout->isRevenue());
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    private function validateCustomer(array $inputParams, Checkout $checkout): void
    {
        if (isset($inputParams['customer'])) {
            self::assertNotNull($checkout->getCustomer());
            self::assertEquals($inputParams['customer']['external_id'], $checkout->getCustomer()->getExternalId());
        }
    }
}
