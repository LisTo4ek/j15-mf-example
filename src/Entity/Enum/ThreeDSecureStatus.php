<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum ThreeDSecureStatus: string
{
    /**
     * 3D Secure authentication succeeded.
     */
    case AUTHENTICATED = 'AUTHENTICATED';

    /**
     * The issuing bank does not support 3D Secure, has not set up 3D Secure for the card,
     * or is experiencing an outage.
     * No authentication was performed, but the card network has provided proof of the attempt.
     * In most cases the attempt qualifies for liability shift, and it is safe to make a charge.
     */
    case ATTEMPT_ACKNOWLEDGED = 'ATTEMPT_ACKNOWLEDGED';

    /**
     * A 3D Secure exemption has been applied to this transaction.
     * Exemption may be requested for a number of reasons including merchant initiation, low value, or low risk.
     */
    case EXEMPTED = 'EXEMPTED';

    /**
     * 3D Secure authentication cannot be run on this card.
     * Liability will generally not be shifted to the issuer.
     */
    case NOT_SUPPORTED = 'NOT_SUPPORTED';

    /**
     * The customer failed 3D Secure authentication.
     */
    case FAILED = 'FAILED';

    /**
     * The issuing bank’s 3D Secure system is temporarily unavailable
     * and the card network is unable to provide proof of the attempt.
     * Liability will generally not be shifted to the issuer.
     */
    case PROCESSING_ERROR = 'PROCESSING_ERROR';

    public function isAuthenticated(): bool
    {
        return $this === self::AUTHENTICATED;
    }
}
