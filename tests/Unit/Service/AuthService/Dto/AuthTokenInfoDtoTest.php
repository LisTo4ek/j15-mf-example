<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\AuthService\Dto;

use App\Service\AuthService\Dto\AuthTokenInfoDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AuthTokenInfoDtoTest extends TestCase
{
    #[Test]
    public function createWillCreateNewAuthTokenInfoDto(): void
    {
        $accessToken = 'test_token';
        $clientId = 'test_client_id';
        $scopes = ['some_scope'];
        $ttl = 3600;

        $dto = AuthTokenInfoDto::create(
            $accessToken,
            $clientId,
            $scopes,
            $ttl
        );

        self::assertInstanceOf(AuthTokenInfoDto::class, $dto);
        self::assertEquals($accessToken, $dto->accessToken);
        self::assertEquals($clientId, $dto->clientId);
        self::assertEquals($scopes, $dto->scopes);
        self::assertEquals($ttl, $dto->ttl);
    }
}
