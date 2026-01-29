<?php

declare(strict_types=1);

namespace App\Provider\Amex\Enum;

enum AmexTransactionType: string
{
    case AUTHENTICATION = 'AUTHENTICATION';
    case AUTHORIZATION = 'AUTHORIZATION';
    case AUTHORIZATION_UPDATE = 'AUTHORIZATION_UPDATE';
    case CAPTURE = 'CAPTURE';
    case PAYMENT = 'PAYMENT';
    case VOID_AUTHORIZATION = 'VOID_AUTHORIZATION';
    case VOID_CAPTURE = 'VOID_CAPTURE';
    case VOID_PAYMENT = 'VOID_PAYMENT';
    case REFUND = 'REFUND';
    case REFUND_REQUEST = 'REFUND_REQUEST';
    case CHARGEBACK = 'CHARGEBACK';
    case VOID_REFUND = 'VOID_REFUND';
    case DISBURSEMENT = 'DISBURSEMENT';
    case FUNDING = 'FUNDING';
    case VERIFICATION = 'VERIFICATION';

    public function isAuthentication(): bool
    {
        return $this === self::AUTHENTICATION;
    }
}
