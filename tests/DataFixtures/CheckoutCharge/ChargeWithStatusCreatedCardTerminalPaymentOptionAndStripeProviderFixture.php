<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardTerminalFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedCardTerminalPaymentOptionAndStripeProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 20000.0;
    public const PROVIDER = Provider::STRIPE;

    public const REFERENCE = '2459dde9-586f-4888-b1d8-e526c90393df';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionCardTerminalFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionCardTerminalFixture::class,
        ];
    }
}
