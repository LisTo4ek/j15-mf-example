<?php

declare(strict_types=1);

namespace App\Provider\Amex\Enum;

enum AmexAuthenticationStatus: string
{
    case ATTEMPTED = 'AUTHENTICATION_ATTEMPTED';
    case AVAILABLE = 'AUTHENTICATION_AVAILABLE';
    case EXEMPT = 'AUTHENTICATION_EXEMPT';
    case FAILED = 'AUTHENTICATION_FAILED';
    case NOT_IN_EFFECT = 'AUTHENTICATION_NOT_IN_EFFECT';
    case NOT_SUPPORTED = 'AUTHENTICATION_NOT_SUPPORTED';
    case PENDING = 'AUTHENTICATION_PENDING';
    case REJECTED = 'AUTHENTICATION_REJECTED';
    case REQUIRED = 'AUTHENTICATION_REQUIRED';
    case SUCCESSFUL = 'AUTHENTICATION_SUCCESSFUL';
    case UNAVAILABLE = 'AUTHENTICATION_UNAVAILABLE';

    public function isAvailable(): bool
    {
        return $this === self::AVAILABLE;
    }

    public function isSuccessful(): bool
    {
        return $this === self::SUCCESSFUL;
    }

    public function isRequired(): bool
    {
        return $this === self::REQUIRED;
    }

    public function isRejected(): bool
    {
        return $this === self::REJECTED;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }

    public function isExempt(): bool
    {
        return $this === self::EXEMPT;
    }

    public function isNotSupported(): bool
    {
        return $this === self::NOT_SUPPORTED;
    }
}
