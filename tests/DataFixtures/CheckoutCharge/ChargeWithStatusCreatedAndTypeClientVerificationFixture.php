<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndTypeClientVerificationFixture extends AbstractDependentFixture
{
    public const AMOUNT = 5000.0;
    public const PROVIDER = Provider::STRIPE;

    public const REFERENCE = '40e9d16f-130d-403f-8cc5-34a3b84e07fa';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionCardFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER,
            CheckoutChargeType::VERIFICATION
        );

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionCardFixture::class,
        ];
    }
}
