<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndArcPaymentsProvider3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndArcPaymentsProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::ARC_PAYMENTS;
    public const AMOUNT = 2000.0;

    public const REFERENCE = 'ae9b7765-19da-4112-b7d4-f29a238dc53a';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndArcPaymentsProvider3DSCardFixture::REFERENCE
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
            ChargeWithStatusOkAndArcPaymentsProvider3DSCardFixture::class,
        ];
    }
}
