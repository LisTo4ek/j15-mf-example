<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndTotalProcessingProviderFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndTotalProcessingProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::TOTAL_PROCESSING;
    public const AMOUNT = 6000.0;
    public const REFERENCE = 'eb71c3a1-9ab5-41e9-b988-6eb5b31b8757';

    public function load(ObjectManager $manager): void
    {
        if (!$this->hasReference(ChargeWithStatusOkAndTotalProcessingProviderFixture::REFERENCE)) {
            $checkoutFixture = new ChargeWithStatusOkAndTotalProcessingProviderFixture();
            $checkoutFixture->setReferenceRepository($this->referenceRepository);
            $checkoutFixture->load($manager);
        }

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndTotalProcessingProviderFixture::REFERENCE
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
            ChargeWithStatusOkAndTotalProcessingProviderFixture::class,
        ];
    }
}
