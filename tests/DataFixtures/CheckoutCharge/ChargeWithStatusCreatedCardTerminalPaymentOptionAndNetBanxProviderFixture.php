<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardTerminalFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedCardTerminalPaymentOptionAndNetBanxProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 20000.0;
    public const PROVIDER = Provider::NET_BANX;

    public const REFERENCE = '8074589c-f44b-4d69-8d32-eeb91c55f923';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionCardTerminalFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionCardTerminalFixture::class,
        ];
    }
}
