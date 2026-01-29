<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminCheckoutController;

use App\Entity\Checkout;
use App\Entity\Enum\Provider;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminCheckoutVerifyTest extends FixtureAwareTestCase
{
    private ?\Redis $redis = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        $this->redis = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->redis->flushAll(false);

        $this->redis = null;

        parent::tearDown();
    }

    #[Test]
    public function verifyWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE);

        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function verifyWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function verifyWhenCheckoutNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_VERIFY]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $body
     */
    #[Test]
    #[DataProvider('invalidRequestDataProvider')]
    public function verifyWhenRequestValidationErrorWillReturnResponseCode412(
        array $body
    ): void {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_VERIFY]);
        $this->doRequest($checkout->getId()->toRfc4122(), $body);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    #[Test]
    public function verifyWhenLogicValidationErrorWillReturnResponseCode422(): void
    {
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusOkAndCurrencyUsdFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_VERIFY]);
        $this->doRequest($checkout->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function verifyWillReturnValidationUrlAndResponseCode200(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_VERIFY]);
        $this->doRequest(
            $checkout->getId()->toRfc4122(),
            [
                'provider' => Provider::STRIPE->value,
                'return_url' => 'http://buisness-class.test',
            ]
        );

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidRequestDataProvider(): iterable
    {
        yield 'with not exist payment' => [
            [
                'payment_id' => 0,
            ],
        ];

        yield 'with wrong provider' => [
            [
                'provider' => 'test',
            ],
        ];

        yield 'with not valid return url' => [
            [
                'return_url' => 'test',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $body
     */
    private function doRequest(string $checkoutId, array $body = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/admin/checkouts/%s/verify', $checkoutId),
            $body
        );
    }
}
