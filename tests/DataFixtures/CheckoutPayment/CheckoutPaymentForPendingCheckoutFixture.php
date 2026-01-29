<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentAffirm;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use Doctrine\Persistence\ObjectManager;

final class CheckoutPaymentForPendingCheckoutFixture extends AbstractDependentFixture
{
    public const AMOUNT = 3000.0;

    public const REFERENCE = '0c3100b3-56fe-43c4-8881-848c86b03505';

    public function load(ObjectManager $manager): void
    {
        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE
        );

        $paymentAffirm = new PaymentAffirm(
            'some_order_id',
            'some_checkout_id',
        );

        $checkoutPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::AFFIRM,
            self::AMOUNT,
            null,
            null,
            null,
            $paymentAffirm
        );

        $manager->persist($checkoutPayment);
        $manager->flush();

        $this->addReference(self::REFERENCE, $checkoutPayment);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusPendingAndCurrencyUsdFixture::class,
        ];
    }
}
