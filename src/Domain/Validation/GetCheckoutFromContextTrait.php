<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Checkout;

trait GetCheckoutFromContextTrait
{
    private function getCheckout(): ?Checkout
    {
        $rootObject = $this->context->getRoot();
        if (
            !\property_exists($rootObject, 'checkout')
            || !$rootObject->checkout instanceof Checkout
        ) {
            return null;
        }

        return $rootObject->checkout;
    }
}
