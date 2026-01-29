<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPMastercardSuccessfulCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusCreatedAndTPProviderAndMastercardSuccessfulCardFixture extends AbstractDependentFixture
{
    public const AMOUNT = 6000.0;
    public const PROVIDER = Provider::TOTAL_PROCESSING;

    public const REFERENCE = 'bcb0c873-d4ee-473b-88f9-1f7e4a385fcc';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithTPMastercardSuccessfulCardFixture::REFERENCE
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
            CheckoutPaymentWithTPMastercardSuccessfulCardFixture::class,
        ];
    }
}
