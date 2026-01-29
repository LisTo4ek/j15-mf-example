<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderAnd3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndAmexProvider3DSCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 2000.0;
    public const PROVIDER = Provider::AMEX;

    public const REFERENCE = '65056798-8d1f-4dfb-8e08-141806dc1c2b';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithAmexProviderAnd3DSCardFixture::REFERENCE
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
            CheckoutPaymentWithAmexProviderAnd3DSCardFixture::class,
        ];
    }
}
