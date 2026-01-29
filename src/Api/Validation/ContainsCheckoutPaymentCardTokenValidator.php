<?php

declare(strict_types=1);

namespace App\Api\Validation;

use App\Domain\Checkout\Service\CheckoutPaymentTokenService;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsCheckoutPaymentCardTokenValidator extends ConstraintValidator
{
    public function __construct(
        private readonly CheckoutPaymentTokenService $tokenService,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsCheckoutPaymentCardToken) {
            throw new UnexpectedTypeException($constraint, ContainsCheckoutPaymentCardToken::class);
        }

        if (empty($value)) {
            return;
        }

        $payment = $this->tokenService->findByToken((string) $value);
        if (!$payment) {
            $this->context->buildViolation($constraint->notFoundMessage)
                ->setCode($constraint::PAYMENT_NOT_FOUND)
                ->addViolation();
        } elseif (!$payment->getPaymentCard()) {
            $this->context->buildViolation($constraint->isNotCardPaymentMessage)
                ->setCode($constraint::IS_NOT_CARD_PAYMENT)
                ->addViolation();
        }
    }
}
