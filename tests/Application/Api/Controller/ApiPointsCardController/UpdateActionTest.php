<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsCardController;

use App\Entity\PointsCard;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\PointsCard\AmexGoldPointsCardFixture;
use App\Tests\DataFixtures\PointsCard\AmexPlatinumPointsCardFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class UpdateActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testUpdateWhenUserNotAuthenticateWillReturnResponseCode401(): void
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
    public function testUpdateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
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
    #[DataProvider('notFountPointsCardRequestDataProvider')]
    public function testUpdateWhenPointsCardNotFoundWillReturnResponseCode404(
        string $type,
        string $fixtureClass,
        string $fixtureReference,
        ?int $id = null,
    ): void {
        $this->addFixture($fixtureClass);
        $this->executeFixtures();

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference($fixtureReference);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($id ?? $pointsCard->getId(), $type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('invalidRequestDataProvider')]
    public function testUpdateWhenRequestIsInvalidWillReturnResponseCode412(
        array $bodyParams,
    ): void {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($pointsCard->getId(), $type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    #[Test]
    public function testUpdateWhenRequestIsUnprocessableWillReturnResponseCode422(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->addFixture(AmexGoldPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexGoldPointsCardFixture::REFERENCE);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($pointsCard->getId(), $type, ['title' => AmexPlatinumPointsCardFixture::TITLE]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function testUpdateWhenTitleIsEqualsWillNotUpdateUpdatedAtAndWillReturnResponseCode200(): void
    {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $updatedAt = clone $pointsCard->getUpdatedAt();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($pointsCard->getId(), $type, ['title' => $pointsCard->getTitle()]);

        self::assertResponseIsSuccessful();

        $checkPointsCard = $this->em->getRepository(PointsCard::class)->find($pointsCard->getId());

        self::assertEquals($updatedAt, $checkPointsCard->getUpdatedAt());
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function testCreateWillReturnResponseCode201(
        array $bodyParams,
    ): void {
        $this->addFixture(AmexPlatinumPointsCardFixture::class);
        $this->executeFixtures();

        $type = 'amex';

        /** @var PointsCard $pointsCard */
        $pointsCard = $this->getReference(AmexPlatinumPointsCardFixture::REFERENCE);

        $updatedAt = clone $pointsCard->getUpdatedAt();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($pointsCard->getId(), $type, $bodyParams);

        self::assertResponseIsSuccessful();

        $checkPointsCard = $this->em->getRepository(PointsCard::class)->find($pointsCard->getId());

        self::assertEquals($bodyParams['title'], $checkPointsCard->getTitle());
        self::assertNotEquals($updatedAt, $checkPointsCard->getUpdatedAt());
    }

    /**
     * @return iterable<string, array<int, mixed>>
     */
    public static function notFountPointsCardRequestDataProvider(): iterable
    {
        yield 'Points type not exist' => [
            'no-exist-type',
            AmexPlatinumPointsCardFixture::class,
            AmexPlatinumPointsCardFixture::REFERENCE,
        ];

        yield 'Points card not found' => [
            'amex',
            AmexPlatinumPointsCardFixture::class,
            AmexPlatinumPointsCardFixture::REFERENCE,
            0,
        ];

        yield 'Points card not belong to points' => [
            'citi',
            AmexPlatinumPointsCardFixture::class,
            AmexPlatinumPointsCardFixture::REFERENCE,
        ];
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
    public static function validRequestDataProvider(): iterable
    {
        yield 'with title' => [
            ['title' => 'New test title'],
        ];
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(int $id, string $type, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_PATCH,
            "/api/points/$type/cards/$id",
            $bodyParams,
        );
    }
}
