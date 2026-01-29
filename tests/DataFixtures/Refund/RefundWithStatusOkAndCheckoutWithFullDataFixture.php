<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\Checkout;
use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedWithFullDataFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusOkAndCheckoutWithFullDataFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::MANUAL;
    public const AMOUNT = 8000.0;
    public const REFERENCE = 'c7df1285-1879-404d-9522-0f6d103e98af';

    public function load(ObjectManager $manager): void
    {
        if (!$this->hasReference(CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE)) {
            $checkoutFixture = new CheckoutWithStatusInitializedWithFullDataFixture();
            $checkoutFixture->setReferenceRepository($this->referenceRepository);
            $checkoutFixture->load($manager);
        }

        /** @var Checkout $checkout */
        $checkout = $this->getReference(
            CheckoutWithStatusInitializedWithFullDataFixture::REFERENCE
        );

        $refund = new Refund(
            $checkout,
            $checkout->getCharges()->first(),
            self::AMOUNT,
            self::PROVIDER
        );

        $refund->setStatus(RefundStatus::OK);

        $manager->persist($refund);
        $manager->flush();

        $this->addReference(self::REFERENCE, $refund);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutWithStatusInitializedWithFullDataFixture::class,
        ];
    }
}
