<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum TransactionType: string
{
    // Check the payer's ability to pay for the order.
    case AUTHENTICATION = 'I';

    // Check the payer's ability to pay for the order and reserve the amount.
    case AUTHORIZATION = 'A';

    // Capture the amount.
    case CAPTURE = 'C';

    // Cancel the authorization.
    case VOID = 'V';

    // Cancel the capture.
    case VOID_CAPTURE = 'W';

    // Refund the amount after capture.
    case REFUND = 'R';

    public function isAuthentication(): bool
    {
        return $this === self::AUTHENTICATION;
    }

    public function isAuthorization(): bool
    {
        return $this === self::AUTHORIZATION;
    }

    public function isCapture(): bool
    {
        return $this === self::CAPTURE;
    }

    public function isVoid(): bool
    {
        return $this === self::VOID;
    }

    public function isVoidCapture(): bool
    {
        return $this === self::VOID_CAPTURE;
    }

    public function isRefund(): bool
    {
        return $this === self::REFUND;
    }

    public function anyVoid(): bool
    {
        return $this->isVoid() || $this->isVoidCapture();
    }
}
