<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusPendingAndManualProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::MANUAL;
    public const AMOUNT = 6000.0;
    public const REFERENCE = '25b643d0-86e8-46fe-9eba-bda9a11cd262';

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

        $refund->setStatus(RefundStatus::PENDING);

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
