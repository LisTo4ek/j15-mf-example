<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsNotEmptyCheckoutPayments extends Constraint
{
    public const EMPTY_PAYMENTS_ERROR = '400fbe75-484a-4796-8b2f-90042a99d196';

    public string $message = 'Payments are empty.';
}
