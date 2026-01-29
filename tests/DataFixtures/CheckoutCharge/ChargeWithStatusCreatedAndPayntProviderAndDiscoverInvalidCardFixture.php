<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntDiscoverInvalidCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndPayntProviderAndDiscoverInvalidCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::PAYNT;

    public const REFERENCE = 'be0aefb5-5ebe-40d0-9734-8558c7a4963d';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPayntDiscoverInvalidCardFixture::REFERENCE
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
            CheckoutPaymentWithPayntDiscoverInvalidCardFixture::class,
        ];
    }
}
