<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\CheckoutPayment;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsCheckoutPaymentBelongCheckoutValidator extends ConstraintValidator
{
    use GetCheckoutFromContextTrait;

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsCheckoutPaymentBelongCheckout) {
            throw new UnexpectedTypeException($constraint, ContainsCheckoutPaymentBelongCheckout::class);
        }

        $checkout = $this->getCheckout();

        if (!$value instanceof CheckoutPayment || empty($checkout)) {
            return;
        }

        if ($value->getCheckout() !== $checkout) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::NOT_BELONG_CHECKOUT_PAYMENTS_ERROR)
                ->addViolation();
        }
    }
}
