<?php

declare(strict_types=1);

namespace App\Provider\Amex\Enum;

enum AmexOrderStatus: string
{
    // The payer was successfully authenticated.
    case AUTHENTICATED = 'AUTHENTICATED';

    // Payer authentication has been initiated but not completed.
    case AUTHENTICATION_INITIATED = 'AUTHENTICATION_INITIATED';

    // Payer authentication was not able to be successfully completed.
    case AUTHENTICATION_UNSUCCESSFUL = 'AUTHENTICATION_UNSUCCESSFUL';

    // Payer authentication was not performed as it was not needed.
    case AUTHENTICATION_NOT_NEEDED = 'AUTHENTICATION_NOT_NEEDED';

    // The payment has been authorized successfully but the authorized amount has not yet been captured,
    // in part, full, or excess.
    case AUTHORIZED = 'AUTHORIZED';

    // The authorized amount for this order, in full or excess, has been captured successfully.
    case CAPTURED = 'CAPTURED';

    // The initial transaction for this order has been voided successfully.
    case CANCELLED = 'CANCELLED';

    // The payment has not been successful.
    case FAILED = 'FAILED';

    // A Chargeback has been processed against this order.
    case CHARGEBACK_PROCESSED = 'CHARGEBACK_PROCESSED';

    // The order amount has successfully been disbursed to the payer.
    case DISBURSED = 'DISBURSED';

    // The payment has been disputed and is under investigation.
    // A request for information has been received or a chargeback is pending.
    case DISPUTED = 'DISPUTED';

    // The card details for this order have successfully been verified. No payment has yet been initiated or made.
    case VERIFIED = 'VERIFIED';

    // The order transfers money to or from the merchant, without the involvement of a payer.
    // For example, recording monthly merchant service fees from your payment service provider.
    case FUNDING = 'FUNDING';

    // A browser payment that has successfully been initiated for this order. No payment has yet been made.
    case INITIATED = 'INITIATED';

    // A refund against captured amounts on this order has been requested but not executed.
    // Requires further action to approve the refund.
    case REFUND_REQUESTED = 'REFUND_REQUESTED';

    // The payment has been captured in part, full, or excess,
    // but the captured amount in full has been refunded successfully.
    case REFUNDED = 'REFUNDED';

    // The payment has been captured in part, full, or excess,
    // but the captured amount in excess has been refunded successfully.
    case EXCESSIVELY_REFUNDED = 'EXCESSIVELY_REFUNDED';

    // The payment has been captured in part, full, or excess,
    // but the captured amount in part has been refunded successfully.
    case PARTIALLY_REFUNDED = 'PARTIALLY_REFUNDED';

    // The authorized amount for this order, in part, has been captured successfully.
    case PARTIALLY_CAPTURED = 'PARTIALLY_CAPTURED';

    // Unknown status.
    case PENDING = 'PENDING';

    public function isAuthenticationInitiated(): bool
    {
        return $this === self::AUTHENTICATION_INITIATED;
    }

    public function isAuthenticated(): bool
    {
        return $this === self::AUTHENTICATED;
    }

    public function isAuthenticationNotNeeded(): bool
    {
        return $this === self::AUTHENTICATION_NOT_NEEDED;
    }

    public function isAuthenticationUnsuccessful(): bool
    {
        return $this === self::AUTHENTICATION_UNSUCCESSFUL;
    }

    public function isAuthorized(): bool
    {
        return $this === self::AUTHORIZED;
    }

    public function isCaptured(): bool
    {
        return $this === self::CAPTURED;
    }
}
