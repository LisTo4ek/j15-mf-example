<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\UserService;

use App\Service\UserService\Response\UserProfileResponse;
use App\Service\UserService\UserService;

final class MockUserService extends UserService
{
    public function getUserProfile(string $token): ?UserProfileResponse
    {
        [$token, $userId, $userEmail, $userName] = \array_pad(\explode(';', $token), 4, null);

        return match ($token) {
            'valid_token' => new UserProfileResponse(
                id: $userId,
                email: $userEmail,
                userName: $userName,
                isActive: true,
                firstName: 'John',
                lastName: 'Doe',
                twoFactorAuth: false,
            ),
            default => null,
        };
    }

    public static function createValidAccessToken(
        string $userId,
        string $userEmail,
        string $userName,
    ): string {
        return \implode(';', [
            'valid_token',
            $userId,
            $userEmail,
            $userName,
        ]);
    }
}
