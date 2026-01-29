<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminRefundController;

use App\Entity\Refund;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Refund\RefundWithStatusCreatedAndManualProviderFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ApiAdminRefundInfoTest extends FixtureAwareTestCase
{
    #[Test]
    public function infoWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function infoWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    public function infoWhenRefundNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_INFO]);
        $this->doRequest(Uuid::v4()->toRfc4122());

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function infoWillReturnResponseCode200(): void
    {
        $this->addFixture(RefundWithStatusCreatedAndManualProviderFixture::class);
        $this->executeFixtures();

        /** @var Refund $refund */
        $refund = $this->getReference(RefundWithStatusCreatedAndManualProviderFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_REFUND_INFO]);
        $this->doRequest($refund->getId()->toRfc4122());

        self::assertResponseIsSuccessful();
    }

    private function doRequest(string $id): void
    {
        $this->client->jsonRequest(
            Request::METHOD_GET,
            \sprintf('/api/admin/refunds/%s', $id)
        );
    }
}
