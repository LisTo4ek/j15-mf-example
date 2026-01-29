<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFailedFixture;
use App\Tests\DataFixtures\ProviderAccount\ProviderAccountWithAffirmProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndAffirmProviderFailedFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 5000.0;
    public const Provider PROVIDER = Provider::AFFIRM;

    public const string REFERENCE = '5f71591b-d7a8-42bd-b5bf-dd59f1c01d4e';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionAffirmFailedFixture::REFERENCE
        );

        /** @var ProviderAccount $providerAccount */
        $providerAccount = $this->getReference(
            ProviderAccountWithAffirmProviderFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $charge->setOrderReference(self::REFERENCE);
        $charge->setProviderAccount($providerAccount);

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionAffirmFailedFixture::class,
            ProviderAccountWithAffirmProviderFixture::class,
        ];
    }
}
