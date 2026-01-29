<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminCheckoutController;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedCreatedOneYearAgoFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use App\Tests\DataFixtures\Customer\CustomerWithObjectIdExternalIdFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminCheckoutListTest extends FixtureAwareTestCase
{
    #[Test]
    public function listWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function listWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    /**
     * @param array<int, string> $fixtures
     * @param array<string, mixed> $filter
     */
    #[Test]
    #[DataProvider('wrongRequestDataProvider')]
    public function listWhenRequestIsNotValidWillReturnResponseCode412(
        array $fixtures,
        array $filter,
    ): void {
        foreach ($fixtures as $fixture) {
            $this->addFixture($fixture);
        }
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_LIST]);
        $this->doRequest($filter);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @param array<int, string> $fixtures
     * @param array<string, mixed> $filter
     */
    #[Test]
    #[DataProvider('checkoutDataProvider')]
    public function listWithFilterWillReturnResponseCode200(
        array $fixtures,
        array $filter,
    ): void {
        foreach ($fixtures as $fixture) {
            $this->addFixture($fixture);
        }
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_LIST]);
        $this->doRequest($filter);

        self::assertResponseIsSuccessful();
    }

    #[Test]
    public function listWithIdsFilterWillReturnResponseCode200(): void
    {
        $this->addFixture(CheckoutWithStatusInitializedWithFullDataFixture::class);
        $this->addFixture(CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout1 */
        $checkout1 = $this->getReference(CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::REFERENCE);
        /** @var Checkout $checkout2 */
        $checkout2 = $this->getReference(CheckoutWithStatusInitializedCreatedOneYearAgoFixture::REFERENCE);

        $filter = [
            'ids' => [
                $checkout1->getId()->toRfc4122(),
                $checkout2->getId()->toRfc4122(),
            ],
        ];

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_CHECKOUT_LIST]);
        $this->doRequest($filter);

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array{array<int, string>, array<string, mixed>}>
     */
    public static function wrongRequestDataProvider(): iterable
    {
        yield 'with wrong date_from filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'date_from' => '2024-05-214',
            ],
        ];

        yield 'with wrong date_to filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'date_to' => '2024-05-214',
            ],
        ];

        yield 'with wrong created_from filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_from' => '2024-05-214 13:05:00',
            ],
        ];

        yield 'with wrong created_to filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_to' => '2024-05-214 14:18:47',
            ],
        ];

        yield 'with wrong created_from without time' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_from' => '2024-05-21',
            ],
        ];

        yield 'with wrong created_to without time' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_to' => '2024-05-21',
            ],
        ];
    }

    /**
     * @return iterable<string, array{array<int, string>, array<string, mixed>}>
     *
     * @throws \DateInvalidOperationException
     */
    public static function checkoutDataProvider(): iterable
    {
        yield 'without filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [],
        ];

        yield 'with statuses filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'statuses' => [CheckoutStatus::CREATED->value, CheckoutStatus::PENDING->value],
            ],
        ];

        yield 'with external_id filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'external_id' => CheckoutWithStatusInitializedCreatedOneYearAgoFixture::REF_ID,
            ],
        ];

        yield 'with customer_id filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'customer_id' => CustomerWithObjectIdExternalIdFixture::EXTERNAL_ID,
            ],
        ];

        yield 'with date_from filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'date_from' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d'),
            ],
        ];

        yield 'with date_to filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'date_to' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d'),
            ],
        ];

        yield 'with provider filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'providers' => [Provider::STRIPE->value, Provider::AFFIRM->value],
            ],
        ];

        yield 'with flow_type filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'flow_type' => CheckoutFlowType::ONLINE->value,
            ],
        ];

        yield 'with currency filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'currency' => Currency::USD->value,
            ],
        ];

        yield 'with payment_options filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'payment_options' => [PaymentOption::CARD->value, PaymentOption::AFFIRM->value],
            ],
        ];

        yield 'with created_from filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_from' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d H:i:s'),
            ],
        ];

        yield 'with created_to filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'created_to' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d H:i:s'),
            ],
        ];

        yield 'with ref_id filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'ref_id' => CheckoutWithStatusInitializedCreatedOneYearAgoFixture::REF_ID,
            ],
        ];

        yield 'with customer_external_id filter' => [
            [
                CheckoutWithStatusInitializedWithFullDataFixture::class,
                CheckoutWithStatusCreatedEmptyPaymentOptionsAndCurrencyUsdFixture::class,
                CheckoutWithStatusInitializedCreatedOneYearAgoFixture::class,
            ],
            [
                'customer_external_id' => CustomerWithObjectIdExternalIdFixture::EXTERNAL_ID,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $filter
     */
    private function doRequest(array $filter = []): void
    {
        $this->client->request(
            Request::METHOD_GET,
            '/api/admin/checkouts',
            $filter
        );
    }
}
