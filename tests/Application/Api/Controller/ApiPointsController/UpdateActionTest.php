<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsController;

use App\Entity\Points;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Points\TestPointsInactiveFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class UpdateActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testUpdateWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $type = 'amex';
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testUpdateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $type = 'amex';
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    #[DataProvider('notFountPointsRequestDataProvider')]
    public function testUpdateWhenPointsNotFoundWillReturnResponseCode404(
        string $type,
    ): void {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($type);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('invalidRequestDataProvider')]
    public function testUpdateWhenRequestIsInvalidWillReturnResponseCode412(
        string $type,
        array $bodyParams,
    ): void {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_PRECONDITION_FAILED);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('unprocessableRequestDataProvider')]
    public function testUpdateWhenRequestIsUnprocessableWillReturnResponseCode422(
        array $bodyParams,
    ): void {
        $this->addFixture(TestPointsInactiveFixture::class);
        $this->executeFixtures();

        $type = TestPointsInactiveFixture::TYPE;

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('validRequestDataProvider')]
    public function testUpdateWillReturnResponseCode200(
        array $bodyParams,
    ): void {
        $this->addFixture(TestPointsInactiveFixture::class);
        $this->executeFixtures();

        $type = TestPointsInactiveFixture::TYPE;

        $points = clone $this->em->getRepository(Points::class)->findOneBy(['type' => $type]);

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_UPDATE]);
        $this->doRequest($type, $bodyParams);

        self::assertResponseIsSuccessful();

        $repository = $this->em->getRepository(Points::class);

        /** @var Points|null $points */
        $checkedPoints = $repository->findOneBy(['type' => $type]);

        if ($bodyParams['min_amount'] ?? false) {
            self::assertSame($bodyParams['min_amount'], $checkedPoints->getMinAmount());
        } else {
            self::assertSame($points->getMinAmount(), $checkedPoints->getMinAmount());
        }

        if ($bodyParams['max_amount'] ?? false) {
            self::assertSame($bodyParams['max_amount'], $checkedPoints->getMaxAmount());
        } else {
            self::assertSame($points->getMaxAmount(), $checkedPoints->getMaxAmount());
        }

        if ($bodyParams['rate'] ?? false) {
            self::assertEqualsWithDelta($bodyParams['rate'], $checkedPoints->getRate(), .01);
        } else {
            self::assertEqualsWithDelta($points->getRate(), $checkedPoints->getRate(), .01);
        }

        if ($bodyParams['active'] ?? false) {
            self::assertSame((bool) $bodyParams['active'], $checkedPoints->isActive());
        } else {
            self::assertSame($points->isActive(), $checkedPoints->isActive());
        }
    }

    /**
     * @return iterable<string, array<string>>
     */
    public static function notFountPointsRequestDataProvider(): iterable
    {
        yield 'not found points' => [
            'not_found_points',
        ];

        yield 'not valid type mask' => [
            'amex_*',
        ];
    }

    /**
     * @return iterable<string, array{0: string, 1: array<string, mixed>}>
     */
    public static function invalidRequestDataProvider(): iterable
    {
        $type = 'amex';

        yield 'invalid min_amount' => [
            $type,
            ['min_amount' => -1],
        ];

        yield 'invalid max_amount' => [
            $type,
            ['max_amount' => -1],
        ];

        yield 'invalid rate' => [
            $type,
            ['rate' => -.1],
        ];
    }

    /**
     * @return iterable<string, array<int, array<string, mixed>>>
     */
    public static function unprocessableRequestDataProvider(): iterable
    {
        $validRequestParams = self::getValidRequestParams();

        yield 'valid request with only changed min_amount' => [
            ['min_amount' => $validRequestParams['max_amount'] + 1],
        ];

        yield 'valid request with only changed max_amount' => [
            ['max_amount' => $validRequestParams['min_amount'] - 1],
        ];
    }

    /**
     * @return iterable<string, array<int, mixed>>
     */
    public static function validRequestDataProvider(): iterable
    {
        $validRequestParams = self::getValidRequestParams();

        yield 'valid request' => [
            $validRequestParams,
        ];

        yield 'valid request with only changed min_amount' => [
            ['min_amount' => $validRequestParams['max_amount'] - 1],
        ];

        yield 'valid request with only changed max_amount' => [
            ['max_amount' => $validRequestParams['min_amount'] + 1],
        ];

        yield 'valid request with only changed rate' => [
            ['rate' => 5.95],
        ];

        yield 'valid request with only changed active' => [
            ['active' => 0],
        ];
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(string $type, array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_PATCH,
            "/api/points/$type",
            $bodyParams,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private static function getValidRequestParams(): array
    {
        return [
            'min_amount' => TestPointsInactiveFixture::MIN_AMOUNT,
            'max_amount' => TestPointsInactiveFixture::MAX_AMOUNT,
            'rate' => TestPointsInactiveFixture::RATE,
            'active' => 0,
        ];
    }
}
