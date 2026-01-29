<?php

declare(strict_types=1);

namespace App\Api\Validation;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsChargeBelongCheckoutValidator extends ConstraintValidator
{
    public function __construct(
        private readonly CheckoutRepository $repository,
        private readonly CheckoutChargeRepository $chargeRepository,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsChargeBelongCheckout) {
            throw new UnexpectedTypeException($constraint, ContainsChargeBelongCheckout::class);
        }

        $charge = $this->getCharge((int) $value);
        $checkout = $this->getCheckout();

        if (!$charge || !$checkout) {
            return;
        }

        if ($charge->getCheckout() !== $checkout) {
            $this->context->buildViolation(\sprintf($constraint->message, $value))
                ->setCode($constraint::NOT_BELONG_ENTITY_ERROR)
                ->addViolation();
        }
    }

    private function getCheckout(): ?Checkout
    {
        $context = $this->context->getRoot();

        if (!$context->checkoutId) {
            return null;
        }

        return $this->repository->find($context->checkoutId);
    }

    private function getCharge(int $value): ?CheckoutCharge
    {
        if ($value === 0) {
            return null;
        }

        return $this->chargeRepository->find($value);
    }
}
