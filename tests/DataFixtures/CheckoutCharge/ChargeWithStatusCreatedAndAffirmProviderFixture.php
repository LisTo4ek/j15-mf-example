<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFixture;
use App\Tests\DataFixtures\ProviderAccount\ProviderAccountWithAffirmProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndAffirmProviderFixture extends AbstractDependentFixture
{
    public const float AMOUNT = 7000.0;
    public const Provider PROVIDER = Provider::AFFIRM;

    public const string REFERENCE = '02fbc709-1ff2-4b03-aa3c-019179b23b7c';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionAffirmFixture::REFERENCE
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
            CheckoutPaymentWithPaymentOptionAffirmFixture::class,
            ProviderAccountWithAffirmProviderFixture::class,
        ];
    }
}
