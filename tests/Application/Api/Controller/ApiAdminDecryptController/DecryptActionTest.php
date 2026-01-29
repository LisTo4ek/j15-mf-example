<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiAdminDecryptController;

use App\Security\Entity\Role;
use App\Tests\Application\AbstractApplicationTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class DecryptActionTest extends AbstractApplicationTestCase
{
    #[Test]
    public function testDecryptWhenUserNotAuthenticateWillReturnResponseCode401(): void
    {
        $this->doRequest('testHash');

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    #[Test]
    public function testDecryptWhenUserAuthenticateButNotHasRoleWillReturnResponseCode403(): void
    {
        $this->doLogin([Role::ROLE_USER]);
        $this->doRequest('testHash');

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    #[Test]
    public function testDecryptWhenCryptoProviderReturnWillReturnResponseCode404(): void
    {
        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_DECRYPT]);
        $this->doRequest('null');

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    #[Test]
    public function testDecryptWithWillReturnResponseCode200(): void
    {
        $hash = 'AQICAHhEKOfiVJOZsu6HgRInslyZMfgo65YjVaNXIroCs7PYrQE3B/WigAV15XqyBGfCNQo/AAAAcjBwBgkqhkiG9w0BBwag' .
            'YzBhAgEAMFwGCSqGSIb3DQEHATAeBglghkgBZQMEAS4wEQQMlaoydydww5wW3MGJAgEQgC+rNqv2ACA6w1WPIWoa0s1f6neVcvkV' .
            'VA1Hf9Z/28klbqqCI8IcW9Xc6TvCCMwNKQ==';

        $this->doLogin([Role::ROLE_USER, Role::ROLE_ADMIN_DECRYPT]);
        $this->doRequest($hash);

        self::assertResponseIsSuccessful();
    }

    private function doRequest(string $hash): void
    {
        $hash = \rawurlencode($hash);

        $this->client->request(
            Request::METHOD_GET,
            "/api/admin/decrypt/$hash",
        );
    }
}
