<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidAmountToBeRefundedValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidAmountToBeRefunded) {
            throw new UnexpectedTypeException($constraint, ContainsValidAmountToBeRefunded::class);
        }

        if ($value === null) {
            return;
        }

        $value = (float) $value;

        if (!$this->isValidAmount($value)) {
            $this->context->buildViolation(ContainsValidAmountToBeRefunded::MESSAGE)
                ->setCode(ContainsValidAmountToBeRefunded::ERROR)
                ->addViolation();
        }
    }

    private function isValidAmount(float $amount): bool
    {
        $charge = $this->getCharge();
        if (!$charge) {
            return true;
        }

        $capturedAmount = $charge->getTransactions()
            ->withType(TransactionType::CAPTURE)
            ->withStatus(TransactionStatus::SUCCESS)
            ->getAmount();

        return $amount <= $capturedAmount;
    }

    private function getCharge(): ?CheckoutCharge
    {
        $rootObject = $this->context->getRoot();
        if (!$rootObject || empty($rootObject->charge)) {
            return null;
        }

        return $rootObject->charge;
    }
}
