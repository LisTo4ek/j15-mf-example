<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Tests\DataFixtures\AbstractDependentFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFixture;
use Doctrine\Persistence\ObjectManager;

final class ChargeWithStatusPendingAndAffirmProviderFixture extends AbstractDependentFixture
{
    public const AMOUNT = 7000.0;
    public const PROVIDER = Provider::AFFIRM;
    public const PROVIDER_REF_ID = '756H-KI73';
    public const PROVIDER_TRANSACTION_ID = 'affirm_transaction_id';

    public const REFERENCE = '3bb2602f-e1ed-4e2a-a50f-1eee34e939bc';

    public function load(ObjectManager $manager): void
    {
        /** @var CheckoutPayment $checkoutPayment */
        $checkoutPayment = $this->getReference(
            CheckoutPaymentWithPaymentOptionAffirmFixture::REFERENCE
        );

        $charge = new CheckoutCharge(
            $checkoutPayment,
            self::AMOUNT,
            self::PROVIDER
        );

        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setOrderReference(self::PROVIDER_TRANSACTION_ID);
        $charge->setStatus(CheckoutChargeStatus::PENDING);

        $manager->persist($charge);
        $manager->flush();

        $this->addReference(self::REFERENCE, $charge);
    }

    public function getDependencies(): array
    {
        return [
            CheckoutPaymentWithPaymentOptionAffirmFixture::class,
        ];
    }
}
