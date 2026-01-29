<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsCardController;

use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\PointsCard\AmexPlatinumPointsCardFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ListActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testListWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testListWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testCreateWhenPointsTypeNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'no-exist-type';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_LIST]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testListWillReturnResponseCode200(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_LIST]);
        $this->doRequest($type);

        self::assertResponseIsSuccessful();

        $response = \json_decode($this->client->getResponse()->getContent(), true);

        self::assertCount(1, $response);
    }

    private function doRequest(string $type): void
    {
        $this->client->jsonRequest(
            Request::METHOD_GET,
            "/api/points/$type/cards",
        );
    }
}
