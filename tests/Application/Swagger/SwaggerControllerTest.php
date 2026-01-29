<?php

declare(strict_types=1);

namespace App\Tests\Application\Swagger;

use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\AdminUser\AdminUserRoleAdminFixture;
use App\Tests\DataFixtures\AdminUser\AdminUserRoleDeveloperFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\User\InMemoryUser;

final class SwaggerControllerTest extends FixtureAwareTestCase
{
    #[Test]
    public function testApiDocWhenUserLoggedInWillReturnResponseCode200(): void
    {
        $this->addFixture(AdminUserRoleDeveloperFixture::class);
        $this->executeFixtures();

        $this->login(AdminUserRoleDeveloperFixture::REFERENCE);

        $this->doApiDocRequest();

        self::assertResponseIsSuccessful();
    }

    #[Test]
    public function testApiDocWhenUserLoggedWithoutDeveloperRoleInWillReturnResponseCode403(): void
    {
        $this->addFixture(AdminUserRoleAdminFixture::class);
        $this->executeFixtures();

        $this->login(AdminUserRoleAdminFixture::REFERENCE);

        $this->doApiDocRequest();

        self::assertResponseStatusCodeSame(403);
    }

    #[Test]
    public function testApiDocWhenUserNotLoggedInWillReturnResponseCode401(): void
    {
        $this->doApiDocRequest();

        self::assertResponseStatusCodeSame(302);
        self::assertResponseHeaderSame('location', 'http://localhost/admin/login');
    }

    private function doApiDocRequest(): void
    {
        $this->client->request(Request::METHOD_GET, '/api/doc');
    }

    /**
     * @param array<string> $roles
     */
    protected function doLogin(array $roles = []): void
    {
        $roles = \array_merge($roles, ['ROLE_DEVELOPER']);

        $user = new InMemoryUser(
            'test',
            'test',
            $roles
        );

        $this->client->loginUser($user);
    }

    private function login(string $ref): void
    {
        $user = $this->getReference($ref);
        $this->client->loginUser($user, 'admin');
    }
}
