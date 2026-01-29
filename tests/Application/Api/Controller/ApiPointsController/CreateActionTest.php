<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsController;

use App\Entity\Points;
use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class CreateActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testCreateWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testCreateWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    #[Test]
    #[DataProvider('invalidRequestDataProvider')]
    public function testCreateWhenRequestIsInvalidWillReturnResponseCode412(
        array $bodyParams,
    ): void {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($bodyParams);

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
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($bodyParams);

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
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_CREATE]);
        $this->doRequest($bodyParams);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $repository = $this->em->getRepository(Points::class);

        /** @var Points|null $points */
        $points = $repository->findOneBy(['type' => $bodyParams['type']]);

        self::assertNotNull($points);
        self::assertSame($bodyParams['min_amount'], $points->getMinAmount());
        self::assertSame($bodyParams['max_amount'], $points->getMaxAmount());
        self::assertEqualsWithDelta($bodyParams['rate'], $points->getRate(), .01);
        self::assertSame($bodyParams['currency'], $points->getCurrency()->value);
        self::assertSame((bool) $bodyParams['active'], $points->isActive());
    }

    /**
     * @return iterable<string, array<int|string, mixed>>
     */
    public static function invalidRequestDataProvider(): iterable
    {
        yield 'empty request' => [
            [],
        ];

        $validRequestParams = self::getValidRequestParams();

        yield 'invalid min_amount' => [
            \array_merge(
                $validRequestParams,
                ['min_amount' => -1]
            ),
        ];

        yield 'invalid max_amount' => [
            \array_merge(
                $validRequestParams,
                ['max_amount' => -1]
            ),
        ];

        yield 'invalid rate' => [
            \array_merge(
                $validRequestParams,
                ['rate' => -.1]
            ),
        ];

        yield 'invalid currency' => [
            \array_merge(
                $validRequestParams,
                ['currency' => 'invalid_currency']
            ),
        ];

        yield 'active null' => [
            \array_merge(
                $validRequestParams,
                ['active' => null]
            ),
        ];
    }

    /**
     * @return iterable<string, array<int|string, mixed>>
     */
    public static function unprocessableRequestDataProvider(): iterable
    {
        $validRequestParams = self::getValidRequestParams();

        yield 'type already exist' => [
            \array_merge(
                $validRequestParams,
                ['type' => 'amex']
            ),
        ];

        yield 'max amount less then min amount' => [
            \array_merge(
                $validRequestParams,
                ['max_amount' => $validRequestParams['min_amount'] - 1]
            ),
        ];

        yield 'min amount great then max amount' => [
            \array_merge(
                $validRequestParams,
                ['min_amount' => $validRequestParams['max_amount'] + 1]
            ),
        ];
    }

    /**
     * @return iterable<string, array<int|string, mixed>>
     */
    public static function validRequestDataProvider(): iterable
    {
        $validRequestParams = self::getValidRequestParams();

        yield 'valid request' => [
            $validRequestParams,
        ];

        yield 'valid request with active true' => [
            \array_merge(
                $validRequestParams,
                ['active' => 1]
            ),
        ];
    }

    /**
     * @param array<string, mixed> $bodyParams
     */
    private function doRequest(array $bodyParams = []): void
    {
        $this->client->jsonRequest(
            Request::METHOD_POST,
            '/api/points',
            $bodyParams,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private static function getValidRequestParams(): array
    {
        return [
            'type' => 'test_points',
            'min_amount' => 100,
            'max_amount' => 1000,
            'rate' => 0.01,
            'currency' => 'USD',
            'active' => 0,
        ];
    }
}
