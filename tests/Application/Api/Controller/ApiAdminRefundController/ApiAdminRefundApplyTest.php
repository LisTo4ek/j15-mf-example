<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminRefundController;

use App\Entity\Refund;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndAffirmProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndAmexProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndArcPaymentsProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndManualProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndStripeProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndTotalProcessingProviderFixture;
use App\Tests\DataFixtures\Refund\RefundWithStatusOkAndManualProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminRefundApplyTest extends FixtureAwareTestCase
{
    #[Test]
    public function createWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function createWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function createWhenRefundNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_APPLY]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function createWhenRefundHasWrongStatusWillReturnResponseCode422(): void
    {
        $this->addFixture(RefundWithStatusOkAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusOkAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_APPLY]);
        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    #[DataProvider('refundDataProvider')]
    public function testCreateWhenRefundProcessedWillReturnResponseCode200(
        string $fixtureClass,
        string $fixtureReference
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_APPLY]);
        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array<int, string>>
     */
    public static function refundDataProvider(): iterable
    {
        yield 'refund with stripe provider' => [
            RefundWithStatusCreatedAndStripeProviderFixture::class,
            RefundWithStatusCreatedAndStripeProviderFixture::REFERENCE,
        ];

        yield 'refund with total_processing provider' => [
            RefundWithStatusCreatedAndTotalProcessingProviderFixture::class,
            RefundWithStatusCreatedAndTotalProcessingProviderFixture::REFERENCE,
        ];

        yield 'refund with affirm provider' => [
            RefundWithStatusCreatedAndAffirmProviderFixture::class,
            RefundWithStatusCreatedAndAffirmProviderFixture::REFERENCE,
        ];

        yield 'refund with amex provider' => [
            RefundWithStatusCreatedAndAmexProviderFixture::class,
            RefundWithStatusCreatedAndAmexProviderFixture::REFERENCE,
        ];

        yield 'refund with arc payments provider' => [
            RefundWithStatusCreatedAndArcPaymentsProviderFixture::class,
            RefundWithStatusCreatedAndArcPaymentsProviderFixture::REFERENCE,
        ];
    }

    private function doRequest(string $id): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            \sprintf('/api/admin/refunds/%s/apply', $id)
        );
    }
}
