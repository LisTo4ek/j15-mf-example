<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Domain\Checkout\Dto\CheckoutItemDto;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidItemsAmountValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidItemsAmount) {
            throw new UnexpectedTypeException($constraint, ContainsValidItemsAmount::class);
        }

        if (!\is_iterable($value) || empty($value)) {
            return;
        }

        $amount = $this->getItemsAmount($value);

        if ($amount <= 0.0) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::WRONG_ITEMS_AMOUNT_ERROR)
                ->addViolation();
        }
    }

    /**
     * @param iterable<CheckoutItemDto> $items
     */
    private function getItemsAmount(iterable $items): float
    {
        $amount = 0.0;
        foreach ($items as $item) {
            $amount += $item->amount;
        }

        return $amount;
    }
}
