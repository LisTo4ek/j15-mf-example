<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidBillingAddressValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidBillingAddress) {
            throw new UnexpectedTypeException($constraint, ContainsValidBillingAddress::class);
        }

        if (!$value instanceof Checkout) {
            return;
        }

        if (!$this->isCardPayment($value)) {
            return;
        }

        $this->validateBillingAddress($value, $constraint);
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

    private function validateBillingAddress(Checkout $checkout, ContainsValidBillingAddress $constraint): void
    {
        if (!$this->isValidBillingAddress($checkout)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::NOT_VALID_BILLING_ADDRESS_ERROR)
                ->addViolation();
        }
    }

    private function isValidBillingAddress(Checkout $checkout): bool
    {
        return $checkout->getAddress()->getZip() !== ''
            && $checkout->getAddress()->getCountry() !== ''
            && $checkout->getAddress()->getCity() !== ''
            && $checkout->getAddress()->getLine1() !== '';
    }
}
