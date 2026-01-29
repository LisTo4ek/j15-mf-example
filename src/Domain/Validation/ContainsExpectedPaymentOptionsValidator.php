<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\CheckoutPayment;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsExpectedPaymentOptionsValidator extends ConstraintValidator
{
    /**
     * @param CheckoutPayment|null $value
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsExpectedPaymentOptions) {
            throw new UnexpectedTypeException($constraint, ContainsExpectedPaymentOptions::class);
        }

        if (empty($value)) {
            return;
        }

        if (!\in_array($value->getPaymentOption(), $constraint->expectedPaymentOptions, true)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::WRONG_PAYMENT_OPTIONS_ERROR)
                ->addViolation();
        }
    }
}
