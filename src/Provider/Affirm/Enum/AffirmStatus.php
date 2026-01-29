<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Enum;

enum AffirmStatus: string
{
    case CREATED = 'created';
    case AUTHORIZED = 'authorized';
    case AUTH_EXPIRED = 'auth_expired';
    case EXPIRED_AUTHORIZATION = 'expired_authorization';
    case CONFIRMATION_EXPIRED = 'confirmation_expired';
    case EXPIRED_CONFIRMATION = 'expired_confirmation';
    case CONFIRMED = 'confirmed';
    case CAPTURED = 'captured';
    case PARTIALLY_CAPTURED = 'partially_captured';
    case DISPUTED = 'disputed';
    case DISPUTE_REFUNDED = 'dispute_refunded';
    case PARTIALLY_REFUNDED = 'partially_refunded';
    case REFUNDED = 'refunded';
    case CANCELED = 'canceled';
    case VOIDED = 'voided';
    case PARTIALLY_VOIDED = 'partially_voided';
    case DECLINED = 'declined';

    case PENDING = 'pending';
    case FAILED = 'failed';
}
