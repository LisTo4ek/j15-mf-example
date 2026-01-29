<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentWithPaymentOptionAffirmFixture extends CheckoutPaymentAffirmFixture
{
    public const float AMOUNT = 7000.0;
    public const string AFFIRM_CHECKOUT_ID = '7b5dee73-f29d-46cc-82a6-16f98d54b6c6';

    public const string REFERENCE = 'd75daeb2-feec-408d-b681-ce91df453f48';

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
