<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndManualProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::MANUAL;
    public const AMOUNT = 6000.0;
    public const REFERENCE = '964a9c8c-96d3-4843-bf69-de566d4b6400';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusAuthorizedAndStipeProviderFixture::REFERENCE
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
            ChargeWithStatusAuthorizedAndStipeProviderFixture::class,
        ];
    }
}
