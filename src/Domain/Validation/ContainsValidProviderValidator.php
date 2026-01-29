<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\Charge\Service\Authorize\PaymentOptionManualProviderService;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidProviderValidator extends ConstraintValidator
{
    public function __construct(
        private AuthorizeService $authorizeService,
        private PaymentOptionManualProviderService $paymentOptionManualProviderService,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidProvider) {
            throw new UnexpectedTypeException($constraint, ContainsValidProvider::class);
        }

        if (!$value) {
            return;
        }

        $this->validateValueAgainstConstraint($value, $constraint);
    }

    private function validateValueAgainstConstraint(mixed $value, ContainsValidProvider $constraint): void
    {
        if (!in_array($value, Provider::cases(), true)) {
            $this->context->buildViolation($constraint::INVALID_PROVIDER_VALUE_ERROR_MESSAGE)
                ->setCode($constraint::INVALID_PROVIDER_VALUE_ERROR_CODE)
                ->addViolation();

            return;
        }

        /** @var CheckoutCharge|null $charge */
        $charge = $this->context->getObject()->charge ?? null;

        if (empty($charge)) {
            return;
        }

        $service = $this->authorizeService->findService($charge, $value);

        if (empty($service)) {
            if (
                $value === Provider::MANUAL
                && $this->paymentOptionManualProviderService->isSupported($charge->getPaymentOption())
            ) {
                return;
            }

            $this->context->buildViolation($constraint::INVALID_PROVIDER_ERROR_MESSAGE)
                ->setCode($constraint::INVALID_PROVIDER_ERROR_CODE)
                ->addViolation();
        }
    }
}
