<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidPaymentOptions extends Constraint
{
    public const WRONG_PAYMENT_OPTIONS_ERROR = 'a5f74812-90a4-438d-bb51-93f3f6428658';

    public string $message = 'Invalid payment option for one of the payments.';
}
