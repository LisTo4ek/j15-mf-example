<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Security\Entity\ApiUser;
use App\Tests\Helpers\MockLoaderTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class AbstractApplicationTestCase extends WebTestCase
{
    use MockLoaderTrait;

    protected ?KernelBrowser $client = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();

        static::loadMocks(static::getTestMocks());
    }

    protected function tearDown(): void
    {
        $this->client = null;
        parent::tearDown();
    }

    /**
     * @param array<string> $roles
     */
    protected function doLogin(array $roles = []): void
    {
        $this->doLoginWithToken('some_token', $roles);
    }

    /**
     * @param array<string> $roles
     */
    protected function doLoginWithToken(string $accessToken, array $roles = []): void
    {
        $user = new ApiUser(
            $accessToken,
            'some_id',
            $roles
        );

        $this->client->loginUser($user);
    }

    /**
     * @return array<string, mixed>
     */
    protected static function getTestMocks(): array
    {
        return [];
    }
}
