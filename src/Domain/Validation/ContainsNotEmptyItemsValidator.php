<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsNotEmptyItemsValidator extends ConstraintValidator
{
    use GetCheckoutFromContextTrait;

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsNotEmptyItems) {
            throw new UnexpectedTypeException($constraint, ContainsNotEmptyItems::class);
        }

        if (\is_null($value) || !empty($value)) {
            return;
        }

        $checkout = $this->getCheckout();

        if (!$checkout) {
            return;
        }

        if (!$checkout->getItems()->isEmpty()) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::EMPTY_ITEMS_ERROR)
                ->addViolation();
        }
    }
}
