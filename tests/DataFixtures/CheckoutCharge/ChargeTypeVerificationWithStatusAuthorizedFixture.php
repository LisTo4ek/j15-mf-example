<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeAmexSuccessCardFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeTypeVerificationWithStatusAuthorizedFixture extends AbstractDependentFixture
{
    public const AMOUNT = 1.54;
    public const PROVIDER = Provider::STRIPE;

    public const REFERENCE = 'c29bfbd7-fe72-4291-bb62-79fcc20c9901';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithStripeAmexSuccessCardFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER,
            CheckoutChargeType::VERIFICATION
        );
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);
        $charge->setAuthorizedAtNow();

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithStripeAmexSuccessCardFixture::class,
        ];
    }
}
