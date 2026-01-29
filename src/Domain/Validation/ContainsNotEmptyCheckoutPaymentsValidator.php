<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsNotEmptyCheckoutPaymentsValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsNotEmptyCheckoutPayments) {
            throw new UnexpectedTypeException($constraint, ContainsNotEmptyCheckoutPayments::class);
        }

        if (!$value instanceof Checkout) {
            return;
        }

        if ($value->getPayments()->isEmpty()) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::EMPTY_PAYMENTS_ERROR)
                ->addViolation();
        }
    }
}
