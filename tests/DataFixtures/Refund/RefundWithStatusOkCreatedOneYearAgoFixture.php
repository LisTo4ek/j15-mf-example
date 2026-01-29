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

final class RefundWithStatusOkCreatedOneYearAgoFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::MANUAL;
    public const AMOUNT = 6000.0;
    public const REFERENCE = 'fe767329-c04d-4f20-95bb-db134b0c2a39';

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
            self::PROVIDER,
            (new \DateTimeImmutable())->sub(new \DateInterval('P1Y'))
        );

        $refund->setStatus(RefundStatus::OK);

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
