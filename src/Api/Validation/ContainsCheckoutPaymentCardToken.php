<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsCheckoutPaymentCardToken extends Constraint
{
    public const PAYMENT_NOT_FOUND = '4935ca00-1011-4013-b9d5-f46c2b998202';
    public const IS_NOT_CARD_PAYMENT = '6ef51b89-6feb-49ff-a9cc-6af955c7f576';

    public string $notFoundMessage = 'Payment by provided token is not found.';
    public string $isNotCardPaymentMessage = 'Payment by provided token is not a card payment.';
}
