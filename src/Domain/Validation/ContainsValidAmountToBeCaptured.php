<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidAmountToBeCaptured extends Constraint
{
    public const string WRONG_AMOUNT_TO_BE_CAPTURED_ERROR = 'c6cc887d-1d2a-406d-a2b6-32861d6e30b0';

    public string $message = 'Invalid amount to be captured. It must be not greater than authorized amount.';
}
