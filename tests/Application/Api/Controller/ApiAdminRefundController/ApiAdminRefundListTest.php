<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminRefundController;

use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use App\Tests\DataFixtures\Customer\CustomerWithObjectIdExternalIdFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkAndCheckoutWithFullDataFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkAndManualProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkCreatedOneYearAgoFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusPendingAndManualProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiAdminRefundListTest extends FixtureAwareTestCase
{
    #[Test]
    public function listWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function listWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    /**
     * @param array<int, string>   $fixtures
     * @param array<string, mixed> $filter
     */
    #[Test]
    #[DataProvider('refundDataProvider')]
    public function listWithFilterWillReturnResponseCode200(
        array $fixtures,
        array $filter
    ): void {
        foreach ($fixtures as $fixture) {
            $this->addFixture($fixture);
        }
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_LIST]);
        $this->doRequest($filter);

        self::assertResponseIsSuccessful();
    }

    #[Test]
    public function listWithIdsFilterWillReturnResponseCode200(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkAndCheckoutWithFullDataFixture::class);
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusPendingAndManualProviderFixture::class);
        $this->addFixture(RefundWithStatusOkCreatedOneYearAgoFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund1 */
        $refund1 = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);
        /** @var Refund $refund2 */
        $refund2 = $this->getReference(RefundWithStatusOkAndManualProviderFixture::REFERENCE);

        $filter = [
            'ids' => [
                $refund1->getId()->toRfc4122(),
                $refund2->getId()->toRfc4122(),
            ],
        ];

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_LIST]);
        $this->doRequest($filter);

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array{array<int, string>, array<string, mixed>}>
     *
     * @throws \DateInvalidOperationException
     */
    public static function refundDataProvider(): iterable
    {
        yield 'without filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [],
        ];

        yield 'with statuses filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [
                'statuses' => [RefundStatus::CREATED->value, RefundStatus::PENDING->value],
            ],
        ];

        yield 'with external_id filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [
                'external_id' => CheckoutWithStatusInitializedWithFullDataFixture::REF_ID,
            ],
        ];

        yield 'with customer_id filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [
                'customer_id' => CustomerWithObjectIdExternalIdFixture::EXTERNAL_ID,
            ],
        ];

        yield 'with date_from filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [
                'date_from' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d'),
            ],
        ];

        yield 'with date_to filter' => [
            [
                RefundWithStatusCreatedAndManualProviderFixture::class,
                RefundWithStatusOkAndCheckoutWithFullDataFixture::class,
                RefundWithStatusOkAndManualProviderFixture::class,
                RefundWithStatusPendingAndManualProviderFixture::class,
                RefundWithStatusOkCreatedOneYearAgoFixture::class,
            ],
            [
                'date_to' => (new \DateTimeImmutable())->sub(new \DateInterval('P1M'))->format('Y-m-d'),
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
            '/api/admin/refunds',
            $filter
        );
    }
}
