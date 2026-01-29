<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsCardController;

use App\Entity\PointsCard;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\PointsCard\AmexPlatinumPointsCardFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class InfoActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testInfoWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $this->doRequest($pointsCard->getId(), $type);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testInfoWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($pointsCard->getId(), $type);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testInfoWhenPointsCardNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $id = 0;
        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest($id, $type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testInfoWhenPointsNotFoundWillReturnResponseCode404(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $type = 'no-exist-type';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest($pointsCard->getId(), $type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testInfoWillReturnResponseCode200(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest($pointsCard->getId(), $type);

        self::assertResponseIsSuccessful();
    }

    private function doRequest(int $id, string $type): void
    {
        $this->client->jsonRequest(
            Request::METHOD_GET,
            "/api/points/$type/cards/$id",
        );
    }
}
