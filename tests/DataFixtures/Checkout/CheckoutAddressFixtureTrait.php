<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Checkout;

use App\Entity\Checkout;

trait CheckoutAddressFixtureTrait
{
    public static function buildCheckoutAddress(Checkout $checkout): void
    {
        $checkoutAddress = $checkout->getAddress();

        $checkoutAddress->setLine1('line1');
        $checkoutAddress->setLine2('line2');
        $checkoutAddress->setCity('city');
        $checkoutAddress->setCountry('country');
        $checkoutAddress->setState('state');
        $checkoutAddress->setZip('zip');
    }
}
