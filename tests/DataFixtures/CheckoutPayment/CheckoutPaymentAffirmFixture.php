<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutPayment;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentAffirm;
use App\Tests\DataFixtures\AbstractDependentFixture;
use Doctrine\Persistence\ObjectManager;

abstract class CheckoutPaymentAffirmFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 0.0;
    public const string AFFIRM_CHECKOUT_ID = '';

    public const string REFERENCE = '';

    protected function create(ObjectManager $manager, Checkout $checkout): void
    {
        $paymentAffirm = new PaymentAffirm(
            'some_order_id',
            static::AFFIRM_CHECKOUT_ID,
        );

        $checkoutPayment = new CheckoutPayment(
            $checkout,
            PaymentOption::AFFIRM,
            static::AMOUNT,
            null,
            null,
            null,
            $paymentAffirm
        );

        $manager->persist($checkoutPayment);
        $manager->flush();

        $this->addReference(static::REFERENCE, $checkoutPayment);
    }
}
