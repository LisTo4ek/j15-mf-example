<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithArcPaymentsProviderWithout3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndArcPaymentsProviderWithout3DSCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 2000.0;
    public const PROVIDER = Provider::ARC_PAYMENTS;

    public const REFERENCE = 'af349525-ad75-4bc5-b25d-92719d192b16';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithArcPaymentsProviderWithout3DSCardFixture::REFERENCE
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
            CheckoutPaymentWithArcPaymentsProviderWithout3DSCardFixture::class,
        ];
    }
}
