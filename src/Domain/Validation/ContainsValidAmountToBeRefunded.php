<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidAmountToBeRefunded extends Constraint
{
    public const string ERROR = '55ef6d5d-0fd6-4ec9-b9a0-793f3dd1287a';
    public const string MESSAGE = 'Invalid amount to be refunded. It must be not greater than captured amount.';
}
