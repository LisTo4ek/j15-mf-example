<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminProviderController;

use App\Security\Entity\Role;
use App\Tests\Application\AbstractApplicationTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ListActionTest extends AbstractApplicationTestCase
{
    #[Test]
    public function listWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function listWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function listWithWillReturnResponseCode200(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_PROVIDER_LIST]);
        $this->doRequest();

        self::assertResponseIsSuccessful();
    }

    private function doRequest(): void
    {
        $this->client->request(
            Request::METHOD_GET,
            '/api/admin/providers',
        );
    }
}
