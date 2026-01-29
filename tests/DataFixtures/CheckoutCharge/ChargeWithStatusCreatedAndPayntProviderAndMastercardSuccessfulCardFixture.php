<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntMastercardSuccessfulCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndPayntProviderAndMastercardSuccessfulCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::PAYNT;

    public const REFERENCE = '530b145b-1a91-4d6f-91ef-dc7e41c7d103';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPayntMastercardSuccessfulCardFixture::REFERENCE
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
            CheckoutPaymentWithPayntMastercardSuccessfulCardFixture::class,
        ];
    }
}
