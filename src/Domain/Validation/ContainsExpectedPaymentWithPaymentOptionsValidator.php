<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsExpectedPaymentWithPaymentOptionsValidator extends ConstraintValidator
{
    /**
     * @param Checkout|null $value
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsExpectedPaymentWithPaymentOptions) {
            throw new UnexpectedTypeException($constraint, ContainsExpectedPaymentWithPaymentOptions::class);
        }

        if (empty($value)) {
            return;
        }

        foreach ($value->getPayments() as $payment) {
            if (\in_array($payment->getPaymentOption(), $constraint->expectedPaymentOptions, true)) {
                return;
            }
        }

        $this->context->buildViolation($constraint->message)
            ->setCode($constraint::WRONG_PAYMENT_OPTIONS_ERROR)
            ->addViolation();
    }
}
