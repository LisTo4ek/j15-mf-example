<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntMastercard3dsSecureCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndPayntProviderAndMastercard3dsSecureCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::PAYNT;

    public const REFERENCE = 'a143363f-109a-4039-b283-8ddc1ee563d3';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPayntMastercard3dsSecureCardFixture::REFERENCE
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
            CheckoutPaymentWithPayntMastercard3dsSecureCardFixture::class,
        ];
    }
}
