<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Enum;

enum AffirmTransactionType: string
{
    case AUTH = 'auth';
    case AUTH_EXPIRED = 'auth_expired';
    case CAPTURE = 'capture';
    case CHARGE_OFF = 'charge_off';
    case CONFIRM = 'confirm';
    case CONFIRMATION_EXPIRED = 'confirmation_expired';
    case EXPIRE_AUTHORIZATION = 'expire_authorization';
    case EXPIRE_CONFIRMATION = 'expire_confirmation';
    case REFUND = 'refund';
    case SPLIT_CAPTURE = 'split_capture';
    case UPDATE = 'update';
    case VOID = 'void';
    case PARTIAL_VOID = 'partial_void';
    case REFUND_VOIDED = 'refund_voided';
}
