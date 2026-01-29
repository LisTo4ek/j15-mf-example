<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiPointsController;

use App\Security\Entity\Role;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Points\TestPointsInactiveFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ListActionTest extends FixtureAwareTestCase
{
    #[Test]
    public function testListWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testListWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testListWhenUserAuthenticateWillReturnResponseCode200(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_LIST]);
        $this->doRequest();

        self::assertResponseIsSuccessful();
    }

    /**
     * @param array<string, mixed> $filter
     */
    #[Test]
    #[DataProvider('filterDataProvider')]
    public function testListWithFilterWillReturnResponseCode200(
        array $filter,
        int $count,
    ): void {
        $this->addFixture(TestPointsInactiveFixture::class);
        $this->executeFixtures();

        $this->doLogin([Role::ROLE_USER, Role::ROLE_POINTS_LIST]);
        $this->doRequest($filter);

        self::assertResponseIsSuccessful();

        $json = \json_decode($this->client->getResponse()->getContent(), true);

        self::assertCount($count, $json['data']);
    }

    /**
     * @return iterable<string, array{0: array<string|int, mixed>, 1: int}>
     */
    public static function filterDataProvider(): iterable
    {
        yield 'all' => [
            [],
            5,
        ];

        yield 'with limit filter' => [
            [
                'limit' => 1,
            ],
            1,
        ];

        yield 'with offset filter' => [
            [
                'offset' => 1,
            ],
            4,
        ];

        yield 'with sortBy filter' => [
            [
                'sort_by' => 'min_amount',
                'sort_dir' => 1,
            ],
            5,
        ];

        yield 'with active filter' => [
            [
                'active' => 1,
            ],
            3,
        ];

        yield 'with inactive filter' => [
            [
                'active' => 0,
            ],
            2,
        ];
    }

    /**
     * @param array<string, mixed> $filter
     */
    private function doRequest(array $filter = []): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/api/points%s', !empty($filter) ? '?' . \http_build_query($filter) : '')
        );
    }
}
