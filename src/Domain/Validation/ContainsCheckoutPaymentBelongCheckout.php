<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsCheckoutPaymentBelongCheckout extends Constraint
{
    public const NOT_BELONG_CHECKOUT_PAYMENTS_ERROR = 'de0855cd-c3f3-4bfe-be03-3adc4959d15e';

    public string $message = "Payment doesn't belong checkout.";
}
