<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeAmex3dsSecureCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndStripeProviderAndAmex3dsSecureCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::STRIPE;

    public const REFERENCE = 'edb35a00-1ba6-4434-808a-676456207bc5';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithStripeAmex3dsSecureCardFixture::REFERENCE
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
            CheckoutPaymentWithStripeAmex3dsSecureCardFixture::class,
        ];
    }
}
