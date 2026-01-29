<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsCardController;

use App\Entity\Points;
use App\Entity\PointsCard;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\PointsCard\AmexPlatinumPointsCardFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class CreateActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testCreateWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $type = 'amex';

        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testCreateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $type = 'amex';

        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testCreateWhenPointsTypeNotFoundWillReturnResponseCode404(): void
    {
        $type = 'no-exist-type';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('invalidRequestDataProvider')]
    public function testCreateWhenRequestIsInvalidWillReturnResponseCode412(
        array $bodyParams,
    ): void {
        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('unprocessableRequestDataProvider')]
    public function testCreateWhenRequestIsUnprocessableWillReturnResponseCode422(
        array $bodyParams,
    ): void {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function testCreateWillReturnResponseCode201(
        array $bodyParams,
    ): void {
        $type = 'amex';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $repository = $this->em->getRepository(Points::class);

        /** @var Points|null $points */
        $points = $repository->findOneBy(['type' => $type]);

        /** @var PointsCard $pointsCard */
        $pointsCard = $points->getPointsCards()->first();

        self::assertEquals($bodyParams['title'], $pointsCard->getTitle());
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidRequestDataProvider(): iterable
    {
        yield 'empty title' => [
            ['title' => ''],
        ];

        yield 'title length less than 3 symbols' => [
            ['title' => 'xx'],
        ];

        yield 'title length more than 255 symbols' => [
            ['title' => \str_repeat('x', 256)],
        ];
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function unprocessableRequestDataProvider(): iterable
    {
        yield 'with exist title' => [
            ['title' => AmexPlatinumPointsCardFixture::TITLE],
        ];
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function validRequestDataProvider(): iterable
    {
        yield 'with title' => [
            ['title' => 'Test title'],
        ];
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(string $type, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            "/api/points/$type/cards",
            $bodyParams,
        );
    }
}
