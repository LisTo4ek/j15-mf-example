<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\AuthService;

use App\Service\AuthService\AuthService;

class MockAuthService extends AuthService
{
    public function getSessionToken(): ?string
    {
        return 'mocked-session-token';
    }
}
