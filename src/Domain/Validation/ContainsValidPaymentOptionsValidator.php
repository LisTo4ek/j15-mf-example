<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Entity\Checkout;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidPaymentOptionsValidator extends ConstraintValidator
{
    use GetCheckoutFromContextTrait;

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidPaymentOptions) {
            throw new UnexpectedTypeException($constraint, ContainsValidPaymentOptions::class);
        }

        $checkout = $this->getCheckout();

        if (empty($value) || empty($checkout)) {
            return;
        }

        if (!$this->isValidPaymentOptions($checkout, $value)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::WRONG_PAYMENT_OPTIONS_ERROR)
                ->addViolation();
        }
    }

    /**
     * @param array<CheckoutPaymentDto> $payments
     */
    private function isValidPaymentOptions(Checkout $checkout, array $payments): bool
    {
        $checkoutPaymentOptions = $checkout->getPaymentOptions();

        foreach ($payments as $payment) {
            if (!\in_array($payment->paymentOption, $checkoutPaymentOptions, true)) {
                return false;
            }
        }

        return true;
    }
}
