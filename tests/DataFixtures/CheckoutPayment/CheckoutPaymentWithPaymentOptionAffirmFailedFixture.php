<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithPaymentOptionAffirmFailedFixture extends CheckoutPaymentAffirmFixture
{
    public const float AMOUNT = 5000.0;
    public const string AFFIRM_CHECKOUT_ID = '28f23401-d09b-4b09-8cfe-7867fda0aa42';

    public const string REFERENCE = 'b1a3d4fa-89b2-4b2f-9661-9c9a04c76bb2';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE
        );

        $this->create($manager, $checkout);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusCreatedAndCurrencyUsdFixture::class,
        ];
    }
}
