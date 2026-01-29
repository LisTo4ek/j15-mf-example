<?php

declare(strict_types=1);

namespace App\Tests\Application\Admin\Controller;

use App\Tests\Application\AbstractApplicationTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\User\InMemoryUser;

final class DashboardControllerTest extends AbstractApplicationTestCase
{
    #[Test]
    public function testDashboardWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(302);
        self::assertResponseHeaderSame('location', 'http://localhost/admin/login');
    }

    #[Test]
    public function testDashboardWhenUserLoggedInWillReturnResponseCode302(): void
    {
        $this->doLogin();

        $this->doRequest();

        self::assertResponseStatusCodeSame(302);
    }

    /**
     * @param array<string> $roles
     */
    protected function doLogin(array $roles = []): void
    {
        $roles = \array_merge($roles, ['ROLE_ADMIN']);

        $user = new InMemoryUser(
            'test',
            'test',
            $roles
        );

        $this->client->loginUser($user);
    }

    private function doRequest(): void
    {
        $this->client->request(
            Request::METHOD_GET,
            '/admin'
        );
    }
}
