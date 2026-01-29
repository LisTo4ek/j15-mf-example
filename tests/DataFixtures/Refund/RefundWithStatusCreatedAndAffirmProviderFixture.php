<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndAffirmProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndAffirmProviderFixture extends AbstractDependentFixture
{
    public const Provider PROVIDER = Provider::AFFIRM;
    public const float AMOUNT = 6000.0;
    public const string REFERENCE = 'eb71c3a1-9ab5-41e9-b988-6eb5b31b8757';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndAffirmProviderFixture::REFERENCE
        );

        $checkout = $charge->getCheckout();

        $refund = new Refund(
            $checkout,
            $charge,
            self::AMOUNT,
            self::PROVIDER
        );

        $manager->persist($refund);
        $manager->flush();

        $this->addReference(self::REFERENCE, $refund);
    }

    public function getDependencies(): array
    {
        return [
            ChargeWithStatusOkAndAffirmProviderFixture::class,
        ];
    }
}
