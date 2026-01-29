<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidBillingContactValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidBillingContact) {
            throw new UnexpectedTypeException($constraint, ContainsValidBillingContact::class);
        }

        if (!$value instanceof Checkout) {
            return;
        }

        if (!$this->isCardPayment($value)) {
            return;
        }

        $this->validateBillingContact($value, $constraint);
    }

    private function isCardPayment(Checkout $checkout): bool
    {
        /** @var CheckoutPayment $payment */
        foreach ($checkout->getPayments() as $payment) {
            if ($payment->getPaymentOption()->anyNotTerminalCard()) {
                return true;
            }
        }

        return false;
    }

    private function validateBillingContact(Checkout $checkout, ContainsValidBillingContact $constraint): void
    {
        if (!$this->isValidBillingContact($checkout)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::NOT_VALID_BILLING_CONTACT_ERROR)
                ->addViolation();
        }
    }

    private function isValidBillingContact(Checkout $checkout): bool
    {
        return $checkout->getContact()->getName()
            && $checkout->getContact()->getEmail()
            && $checkout->getContact()->getPhone();
    }
}
