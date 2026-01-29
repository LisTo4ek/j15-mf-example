<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Refund;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndAmexProvider3DSCardFixture;
use Doctrine\Persistence\ObjectManager;

final class RefundWithStatusCreatedAndAmexProviderFixture extends AbstractDependentFixture
{
    public const PROVIDER = Provider::AMEX;
    public const AMOUNT = 2000.0;
    public const REFERENCE = '1ecf8f1f-0767-4c31-bae1-75f138456f7c';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(
            ChargeWithStatusOkAndAmexProvider3DSCardFixture::REFERENCE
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
            ChargeWithStatusOkAndAmexProvider3DSCardFixture::class,
        ];
    }
}
