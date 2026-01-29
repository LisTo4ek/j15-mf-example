<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndStipeProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndStripeProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::STRIPE;
    public const AMOUNT = 6000.0;
    public const REFERENCE = 'ea601b78-0ff9-4843-bd51-29998f0ce72f';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndStipeProviderFixture::REFERENCE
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
            ChargeWithStatusOkAndStipeProviderFixture::class,
        ];
    }
}
