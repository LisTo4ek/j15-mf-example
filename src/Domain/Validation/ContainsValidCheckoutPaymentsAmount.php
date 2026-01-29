<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidCheckoutPaymentsAmount extends Constraint
{
    public const WRONG_PAYMENTS_AMOUNT_ERROR = 'a51171d0-9bec-4010-8019-e37bc04a2c4a';

    public string $message = 'Total amounts of the Checkout, items and payments must be equal.';
}
