<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsController;

use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Points\AmexNotActivePointsFixture;
use App\Tests\DataFixtures\PointsCard\AmexPlatinumPointsCardFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class InfoActionTest extends FixtureAwareTestCase
{
    #[Test]
    #[DataProvider('pointsTypeDataProvider')]
    public function testInfoWhenUserNotAuthenticateWillReturnResponseCode401(
        string $type,
    ): void {
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    #[DataProvider('pointsTypeDataProvider')]
    public function testInfoWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(
        string $type,
    ): void {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testInfoWhenPointsNotFoundWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest('test');

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testInfoWhenPointsNotActiveWillReturnResponseCode200(): void
    {
        $this->addFixture(AmexNotActivePointsFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest('amex');

        self::assertResponseIsSuccessful();
    }

    #[Test]
    #[DataProvider('pointsTypeDataProvider')]
    public function testInfoWhenPointsFoundWillReturnResponseCode200(
        string $type,
    ): void {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_INFO]);
        $this->doRequest($type);

        self::assertResponseIsSuccessful();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function pointsTypeDataProvider(): iterable
    {
        $points = [
            'amex',
            'citi',
            'chase',
            'capital_one',
        ];

        foreach ($points as $type) {
            yield "with type $type" => [
                $type,
            ];
        }
    }

    private function doRequest(string $type): void
    {
        $this->client->request(
            Request::METHOD_GET,
            "/api/points/$type",
        );
    }
}
