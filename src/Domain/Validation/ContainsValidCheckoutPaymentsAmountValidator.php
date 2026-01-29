<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidCheckoutPaymentsAmountValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidCheckoutPaymentsAmount) {
            throw new UnexpectedTypeException($constraint, ContainsValidCheckoutPaymentsAmount::class);
        }

        if (
            !$value instanceof Checkout
            || $value->getPayments()->isEmpty()
            || $value->getItems()->isEmpty()
        ) {
            return;
        }

        if (!$this->validateAmount($value)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::WRONG_PAYMENTS_AMOUNT_ERROR)
                ->addViolation();
        }
    }

    private function validateAmount(Checkout $checkout): bool
    {
        $amount = $checkout->getAmount();
        $paymentsAmount = \array_reduce(
            $checkout->getPayments()->toArray(),
            static function (float $total, CheckoutPayment $payment) {
                return $total + $payment->getAmount();
            },
            0.0
        );
        $itemsAmount = \array_reduce(
            $checkout->getItems()->toArray(),
            static function (float $total, CheckoutItem $item) {
                return $total + $item->getAmount();
            },
            0.0
        );

        $diffItemsAmount = \round(100 * ($itemsAmount - $amount));
        $diffPaymentsAmount = \round(100 * ($paymentsAmount - $amount));

        return \abs($diffItemsAmount) <= 0 && $diffPaymentsAmount >= 0;
    }
}
